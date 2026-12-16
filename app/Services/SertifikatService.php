<?php

namespace App\Services;

use App\Exceptions\SertifikatException;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Opd;
use App\Models\PersetujuanTte;
use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Alur: Admin mengajukan sertifikat peserta berstatus Lulus -> Kepala OPD menyetujui (ACC TTE)
 * -> nomor & token verifikasi (QR) diterbitkan -> peserta mengunduh PDF.
 */
class SertifikatService
{
    /** @return array{dibuat:int, dilewati:int} */
    public function ajukan(Training $training, User $oleh): array
    {
        if (! $training->opd_id) {
            throw new SertifikatException('Pelatihan belum memiliki OPD penyelenggara; lengkapi dulu agar Kepala OPD dapat menandatangani.');
        }

        $dibuat = 0;
        $dilewati = 0;

        DB::transaction(function () use ($training, $oleh, &$dibuat, &$dilewati) {
            $peserta = Enrollment::with('certificate')
                ->where('training_id', $training->id)
                ->where('status_pendaftaran', 'Lulus')
                ->lockForUpdate()
                ->get();

            foreach ($peserta as $e) {
                $cert = $e->certificate;
                if ($cert && in_array($cert->status_tte, ['Menunggu TTE', 'Ditandatangani'], true)) {
                    $dilewati++;
                    continue;
                }

                $p = PersetujuanTte::updateOrCreate(
                    ['enrollment_id' => $e->id, 'jenis_dokumen' => 'sertifikat'],
                    [
                        'user_id' => $e->user_id,
                        'training_id' => $training->id,
                        'opd_id' => $training->opd_id,
                        'status_tte' => 'Menunggu TTE',
                        'penandatangan_id' => null,
                        'catatan_tte' => null,
                        'tte_signed_at' => null,
                    ]
                );

                Certificate::updateOrCreate(
                    ['enrollment_id' => $e->id],
                    [
                        'nomor_sertifikat' => $cert->nomor_sertifikat ?? 'DRAFT-' . $e->id,
                        'jumlah_jp' => (int) $training->total_jp,
                        'tanggal_terbit' => now()->toDateString(),
                        'status_tte' => 'Menunggu TTE',
                        'catatan_tte' => null,
                        'penandatangan_id' => null,
                        'tte_signed_at' => null,
                        'siap_terbit' => false,
                        'persetujuan_tte_id' => $p->id,
                        'diajukan_at' => now(),
                        'dibuat_oleh' => $oleh->id,
                    ]
                );

                $dibuat++;
            }
        });

        return compact('dibuat', 'dilewati');
    }

    /** ACC TTE oleh Kepala OPD: menerbitkan nomor dan token verifikasi. */
    public function tandatangani(int $persetujuanId, User $kepala): Certificate
    {
        return DB::transaction(function () use ($persetujuanId, $kepala) {
            $p = PersetujuanTte::whereKey($persetujuanId)->lockForUpdate()->firstOrFail();
            $this->pastikanBerwenang($p, $kepala);

            if ($p->status_tte !== 'Menunggu TTE') {
                throw new SertifikatException('Pengajuan ini sudah diproses.');
            }

            $e = Enrollment::with('training')->find($p->enrollment_id);
            if (! $e || $e->status_pendaftaran !== 'Lulus') {
                throw new SertifikatException('Peserta tidak lagi berstatus Lulus; sertifikat tidak dapat ditandatangani.');
            }

            $cert = Certificate::where('enrollment_id', $e->id)->lockForUpdate()->firstOrFail();

            $cert->update([
                'nomor_sertifikat' => $this->nomorBerikutnya((int) $p->opd_id, (int) now()->year),
                'tanggal_terbit' => now()->toDateString(),
                'jumlah_jp' => (int) $e->training->total_jp,
                'status_tte' => 'Ditandatangani',
                'catatan_tte' => null,
                'penandatangan_id' => $kepala->id,
                'tte_signed_at' => now(),
                'tte_hash_token' => $this->tokenUnik(),
                'siap_terbit' => true,
            ]);

            $p->update([
                'status_tte' => 'Ditandatangani',
                'penandatangan_id' => $kepala->id,
                'tte_signed_at' => now(),
            ]);

            return $cert->refresh();
        });
    }

    public function tolak(int $persetujuanId, User $kepala, string $catatan): void
    {
        DB::transaction(function () use ($persetujuanId, $kepala, $catatan) {
            $p = PersetujuanTte::whereKey($persetujuanId)->lockForUpdate()->firstOrFail();
            $this->pastikanBerwenang($p, $kepala);

            if ($p->status_tte !== 'Menunggu TTE') {
                throw new SertifikatException('Pengajuan ini sudah diproses.');
            }

            $p->update([
                'status_tte' => 'Ditolak',
                'penandatangan_id' => $kepala->id,
                'catatan_tte' => $catatan,
                'tte_signed_at' => now(),
            ]);

            Certificate::where('enrollment_id', $p->enrollment_id)->update([
                'status_tte' => 'Ditolak',
                'catatan_tte' => $catatan,
                'siap_terbit' => false,
            ]);
        });
    }

    private function pastikanBerwenang(PersetujuanTte $p, User $kepala): void
    {
        if ($kepala->role !== 'kepala_opd' || ! $kepala->opd_id || (int) $p->opd_id !== (int) $kepala->opd_id) {
            throw new SertifikatException('Anda bukan penandatangan yang berwenang untuk pengajuan ini.');
        }
    }

    private function nomorBerikutnya(int $opdId, int $tahun): string
    {
        DB::table('sertifikat_counters')->insertOrIgnore([
            'tahun' => $tahun, 'opd_id' => $opdId, 'terakhir' => 0, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $baris = DB::table('sertifikat_counters')->where('tahun', $tahun)->where('opd_id', $opdId)->lockForUpdate()->first();
        $urut = $baris->terakhir + 1;
        DB::table('sertifikat_counters')->where('id', $baris->id)->update(['terakhir' => $urut, 'updated_at' => now()]);

        $opd = Opd::find($opdId);
        $singkatan = preg_replace('/[^A-Za-z0-9\-]/', '', (string) ($opd?->singkatan ?: $opd?->kode_opd ?: 'OPD'));

        return strtr(config('sidik.sertifikat.nomor_format'), [
            '{seq}' => str_pad((string) $urut, (int) config('sidik.sertifikat.digit_urut', 4), '0', STR_PAD_LEFT),
            '{opd}' => $singkatan,
            '{tahun}' => (string) $tahun,
        ]);
    }

    private function tokenUnik(): string
    {
        do {
            $token = strtoupper(Str::random(24));
        } while (Certificate::where('tte_hash_token', $token)->exists());

        return $token;
    }
}

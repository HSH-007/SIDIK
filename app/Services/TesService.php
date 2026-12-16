<?php

namespace App\Services;

use App\Exceptions\TesException;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class TesService
{
    private const GRACE_DETIK = 60;

    public function __construct(private KelulusanService $kelulusan)
    {
    }

    public function batasPercobaan(Enrollment $e, string $tipe): int
    {
        return $tipe === 'Pretest' ? 1 : max(1, (int) $e->training->maks_percobaan_posttest);
    }

    /** Batas waktu pengerjaan (null = tanpa batas). */
    public function tenggat(AssessmentAttempt $a, Enrollment $e)
    {
        $menit = $e->training->durasi_tes_menit;

        return $menit ? $a->mulai_at->copy()->addMinutes($menit) : null;
    }

    private function kedaluwarsa(AssessmentAttempt $a, Enrollment $e): bool
    {
        $tenggat = $this->tenggat($a, $e);

        return $tenggat && now()->greaterThan($tenggat->copy()->addSeconds(self::GRACE_DETIK));
    }

    /** Alasan tes belum boleh dikerjakan (null = boleh). */
    public function alasanTidakBisa(Enrollment $e, string $tipe): ?string
    {
        $t = $e->training;

        if ($e->status_pendaftaran === 'Lulus') {
            return 'Anda sudah dinyatakan lulus pada pelatihan ini.';
        }
        if ($e->status_pendaftaran !== 'Diterima') {
            return 'Tes hanya untuk peserta dengan status Diterima.';
        }
        if (! in_array($t->status, ['Dibuka', 'Berlangsung'], true)) {
            return 'Pelatihan ini sudah ditutup.';
        }
        if ($t->tanggal_mulai->isFuture()) {
            return 'Tes dibuka mulai ' . $t->tanggal_mulai->format('d/m/Y') . '.';
        }
        if (! Assessment::where('training_id', $t->id)->where('tipe', $tipe)->exists()) {
            return 'Soal ' . $tipe . ' belum tersedia.';
        }

        if ($tipe === 'Posttest') {
            if ($t->materi_wajib_sebelum_posttest) {
                $total = $t->modules()->count();
                $selesai = $total > 0 ? $e->moduleCompletions()->count() : 0;
                if ($selesai < $total) {
                    return "Selesaikan seluruh materi terlebih dahulu ({$selesai}/{$total}).";
                }
            }

            $perluPretest = Assessment::where('training_id', $t->id)->where('tipe', 'Pretest')->exists();
            $pretestSelesai = $e->attempts()->where('tipe', 'Pretest')->whereNotNull('selesai_at')->exists();
            if ($perluPretest && ! $pretestSelesai) {
                return 'Kerjakan Pre-test terlebih dahulu.';
            }
        }

        $selesai = $e->attempts()->where('tipe', $tipe)->whereNotNull('selesai_at')->count();
        if ($selesai >= $this->batasPercobaan($e, $tipe)) {
            return 'Kesempatan mengerjakan ' . $tipe . ' sudah habis.';
        }

        return null;
    }

    /** Mulai percobaan baru atau lanjutkan yang sedang berjalan. */
    public function mulai(Enrollment $enrollment, string $tipe): AssessmentAttempt
    {
        return DB::transaction(function () use ($enrollment, $tipe) {
            $e = Enrollment::with('training')->whereKey($enrollment->id)->lockForUpdate()->firstOrFail();

            $berjalan = $e->attempts()->where('tipe', $tipe)->whereNull('selesai_at')->latest('id')->first();
            if ($berjalan) {
                if (! $this->kedaluwarsa($berjalan, $e)) {
                    return $berjalan;
                }
                $this->nilai($berjalan, $e, []); // waktu habis: dinilai kosong
                $e->refresh();
            }

            if ($alasan = $this->alasanTidakBisa($e, $tipe)) {
                throw new TesException($alasan);
            }

            $ids = Assessment::where('training_id', $e->training_id)->where('tipe', $tipe)->orderBy('id')->pluck('id')->all();
            if ($e->training->acak_soal) {
                shuffle($ids);
            }

            return $e->attempts()->create([
                'tipe' => $tipe,
                'soal_order' => $ids,
                'total' => count($ids),
                'mulai_at' => now(),
            ]);
        });
    }

    /** @param  array<int,string>  $jawaban  soal_id => A..D */
    public function kirim(Enrollment $enrollment, string $tipe, int $attemptId, array $jawaban): AssessmentAttempt
    {
        return DB::transaction(function () use ($enrollment, $tipe, $attemptId, $jawaban) {
            $e = Enrollment::with('training')->whereKey($enrollment->id)->lockForUpdate()->firstOrFail();

            $attempt = $e->attempts()->where('tipe', $tipe)->lockForUpdate()->find($attemptId);
            if (! $attempt) {
                throw new TesException('Percobaan tes tidak ditemukan.');
            }
            if ($attempt->selesai_at) {
                throw new TesException('Jawaban untuk percobaan ini sudah dikirim.');
            }

            // Lewat tenggat (+toleransi): jawaban tidak dihitung
            $this->nilai($attempt, $e, $this->kedaluwarsa($attempt, $e) ? [] : $jawaban);

            return $attempt->refresh();
        });
    }

    private function nilai(AssessmentAttempt $attempt, Enrollment $e, array $jawaban): void
    {
        $kunci = Assessment::whereIn('id', $attempt->soal_order)->pluck('kunci_jawaban', 'id');

        $bersih = [];
        $benar = 0;
        foreach ($attempt->soal_order as $soalId) {
            $pilih = strtoupper((string) ($jawaban[$soalId] ?? ''));
            if (! in_array($pilih, Assessment::OPSI, true)) {
                continue;
            }
            $bersih[$soalId] = $pilih;
            if (isset($kunci[$soalId]) && $kunci[$soalId] === $pilih) {
                $benar++;
            }
        }

        $total = max(1, (int) $attempt->total);
        $nilai = round($benar / $total * 100, 2);

        $attempt->update([
            'jawaban' => $bersih,
            'benar' => $benar,
            'nilai' => $nilai,
            'selesai_at' => now(),
        ]);

        if ($attempt->tipe === 'Pretest') {
            $e->update(['nilai_pretest' => $nilai]);
        } else {
            // Nilai terbaik yang dipakai
            $e->update(['nilai_posttest' => max((float) $e->nilai_posttest, $nilai)]);
        }

        $this->kelulusan->sinkron($e);
    }
}

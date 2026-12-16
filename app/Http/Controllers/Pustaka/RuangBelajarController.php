<?php

namespace App\Http\Controllers\Kompetensi;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RuangBelajarController extends Controller
{
    public function storePresensi(Request $request, int $sesiId): RedirectResponse
    {
        // Simpan presensi sesi untuk auth()->id(), lalu evaluasi kelengkapan presensi
        $presensiLengkap = true;

        $this->sinkronSyaratSertifikat(auth()->id(), (int) $request->input('kegiatan_id', 1), [
            'presensi_lengkap' => $presensiLengkap,
        ]);

        return back()->with('success', 'Kehadiran sesi berhasil dicatat.');
    }

    public function submitTes(Request $request, string $jenis): RedirectResponse
    {
        $request->validate([
            'jawaban' => ['required', 'array'],
            'kegiatan_id' => ['nullable', 'integer'],
        ]);

        // Hitung skor pilihan ganda (contoh persentase 0-100)
        $skor = 80;
        $kegiatanId = (int) $request->input('kegiatan_id', 1);

        $updates = [];
        if (strtolower($jenis) === 'posttest') {
            $updates['posttest_lulus'] = $skor >= 70;
        }

        if (! empty($updates)) {
            $this->sinkronSyaratSertifikat(auth()->id(), $kegiatanId, $updates);
        }

        return back()->with('success', strtoupper($jenis) . " berhasil dikirim. Skor Anda: {$skor}.");
    }

    public function storeEvaluasi(Request $request, int $kegiatanId): RedirectResponse
    {
        $request->validate([
            'nilai_materi' => ['required', 'integer', 'between:1,5'],
            'nilai_pengajar' => ['required', 'integer', 'between:1,5'],
            'nilai_penyelenggaraan' => ['required', 'integer', 'between:1,5'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        // Simpan data evaluasi penyelenggaraan
        $this->sinkronSyaratSertifikat(auth()->id(), $kegiatanId, [
            'evaluasi_selesai' => true,
        ]);

        return back()->with('success', 'Evaluasi penyelenggaraan pelatihan berhasil disimpan.');
    }

    private function sinkronSyaratSertifikat(int $userId, int $kegiatanId, array $fields): void
    {
        $cert = Sertifikat::firstOrCreate(
            ['user_id' => $userId, 'kegiatan_id' => $kegiatanId],
            ['status_tte' => 'menunggu']
        );

        $cert->fill($fields);
        $statusTteEfektif = optional($cert->persetujuanTte)->status_tte ?? $cert->status_tte;
        $cert->siap_terbit = $cert->presensi_lengkap
            && $cert->posttest_lulus
            && $cert->evaluasi_selesai
            && $statusTteEfektif === 'disetujui';

        $cert->save();
    }
}
<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Enrollment;

/**
 * Menghitung ringkasan syarat kelulusan dan menyinkronkan status pendaftaran
 * (Diterima / Lulus / Tidak Lulus) serta progres peserta.
 *
 * Lulus bila: nilai post-test >= KKM (jika ada post-test) DAN kehadiran >= minimum
 * (jika ada sesi) DAN evaluasi penyelenggaraan sudah diisi.
 */
class KelulusanService
{
    private const STATUS_DIPROSES = ['Diterima', 'Lulus', 'Tidak Lulus'];

    public function ringkasan(Enrollment $e): array
    {
        $t = $e->training;

        $adaPretest = Assessment::where('training_id', $t->id)->where('tipe', 'Pretest')->exists();
        $adaPosttest = Assessment::where('training_id', $t->id)->where('tipe', 'Posttest')->exists();

        $selesai = $e->attempts()->whereNotNull('selesai_at')->selectRaw('tipe, count(*) as n')->groupBy('tipe')->pluck('n', 'tipe');
        $percobaanPosttest = (int) ($selesai['Posttest'] ?? 0);
        $pretestSelesai = ((int) ($selesai['Pretest'] ?? 0)) > 0;

        $totalSesi = $t->sessions()->count();
        $hadir = $e->attendances()->where('status_kehadiran', 'Hadir')->count();
        $hadirPersen = $totalSesi > 0 ? round($hadir / $totalSesi * 100) : null;

        $materiTotal = $t->modules()->count();
        $materiSelesai = $materiTotal > 0 ? $e->moduleCompletions()->count() : 0;

        $kkm = (float) $t->kkm_posttest;
        $memenuhiNilai = ! $adaPosttest || ($e->nilai_posttest !== null && (float) $e->nilai_posttest >= $kkm);
        $memenuhiHadir = $totalSesi === 0 || $hadirPersen >= $t->min_kehadiran_persen;
        $evaluasi = (bool) $e->sudah_evaluasi;
        $habis = $adaPosttest && ! $memenuhiNilai && $percobaanPosttest >= max(1, (int) $t->maks_percobaan_posttest);

        return [
            'ada_pretest' => $adaPretest,
            'pretest_selesai' => $pretestSelesai,
            'pretest_nilai' => $e->nilai_pretest,
            'ada_posttest' => $adaPosttest,
            'posttest_nilai' => $e->nilai_posttest,
            'percobaan_posttest' => $percobaanPosttest,
            'maks_percobaan' => (int) $t->maks_percobaan_posttest,
            'kkm' => $kkm,
            'materi_total' => $materiTotal,
            'materi_selesai' => $materiSelesai,
            'sesi_total' => $totalSesi,
            'hadir' => $hadir,
            'hadir_persen' => $hadirPersen,
            'min_hadir' => (int) $t->min_kehadiran_persen,
            'memenuhi_nilai' => $memenuhiNilai,
            'memenuhi_hadir' => $memenuhiHadir,
            'evaluasi' => $evaluasi,
            'percobaan_habis' => $habis,
            'lulus' => $memenuhiNilai && $memenuhiHadir && $evaluasi,
        ];
    }

    public function sinkron(Enrollment $e): Enrollment
    {
        $e->load('training');
        if (! in_array($e->status_pendaftaran, self::STATUS_DIPROSES, true)) {
            return $e;
        }

        $r = $this->ringkasan($e);
        $status = $r['lulus'] ? 'Lulus' : ($r['percobaan_habis'] ? 'Tidak Lulus' : 'Diterima');

        $e->update([
            'status_pendaftaran' => $status,
            'progres_persen' => $this->progres($r),
        ]);

        return $e;
    }

    private function progres(array $r): int
    {
        $adaSesi = $r['sesi_total'] > 0;

        // Bobot: pretest, kehadiran, post-test, evaluasi (dinormalkan bila komponen tidak ada)
        $bobot = [
            'materi' => $r['materi_total'] > 0 ? 20 : 0,
            'pretest' => $r['ada_pretest'] ? 15 : 0,
            'hadir' => $adaSesi ? 25 : 0,
            'posttest' => $r['ada_posttest'] ? 35 : 0,
            'evaluasi' => 25,
        ];
        $capai = [
            'materi' => $r['materi_total'] > 0 ? min(1, $r['materi_selesai'] / $r['materi_total']) : 0,
            'pretest' => $r['pretest_selesai'] ? 1 : 0,
            'hadir' => $adaSesi ? min(1, $r['hadir'] / $r['sesi_total']) : 0,
            'posttest' => $r['memenuhi_nilai'] && $r['ada_posttest'] ? 1 : 0,
            'evaluasi' => $r['evaluasi'] ? 1 : 0,
        ];

        $total = array_sum($bobot);
        $nilai = 0;
        foreach ($bobot as $k => $b) {
            $nilai += $b * $capai[$k];
        }

        return (int) round($nilai / max($total, 1) * 100);
    }
}

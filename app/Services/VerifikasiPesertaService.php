<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Training;
use Illuminate\Support\Facades\DB;

class VerifikasiPesertaService
{
    /**
     * Terima/tolak pendaftar. Status akhir (Lulus/Tidak Lulus) tidak diubah.
     * Menerima kembali peserta yang ditolak tetap menghormati kuota.
     *
     * @param  int[]  $enrollmentIds
     * @return array{berubah:int, dilewati:int, alasan:string[]}
     */
    public function ubahStatus(Training $training, array $enrollmentIds, string $aksi, ?string $catatan = null): array
    {
        abort_unless(in_array($aksi, ['Diterima', 'Ditolak'], true), 422);

        return DB::transaction(function () use ($training, $enrollmentIds, $aksi, $catatan) {
            $t = Training::whereKey($training->getKey())->lockForUpdate()->firstOrFail();

            $sisa = $t->kuota > 0 ? $t->kuota - $t->terisi() : null; // null = tak terbatas
            $berubah = 0;
            $dilewati = 0;
            $alasan = [];

            $rows = Enrollment::with('user:id,name')
                ->where('training_id', $t->id)
                ->whereIn('id', $enrollmentIds)
                ->lockForUpdate()
                ->get();

            foreach ($rows as $e) {
                if (in_array($e->status_pendaftaran, ['Lulus', 'Tidak Lulus'], true) || $e->status_pendaftaran === $aksi) {
                    $dilewati++;
                    continue;
                }

                if ($aksi === 'Diterima' && $e->status_pendaftaran === 'Ditolak') {
                    if ($sisa !== null && $sisa <= 0) {
                        $dilewati++;
                        $alasan[] = $e->user->name . ': kuota penuh';
                        continue;
                    }
                    $sisa = $sisa === null ? null : $sisa - 1;
                } elseif ($aksi === 'Ditolak' && $sisa !== null) {
                    $sisa++;
                }

                $e->update([
                    'status_pendaftaran' => $aksi,
                    'catatan_verifikator' => $catatan,
                ]);
                $berubah++;
            }

            return compact('berubah', 'dilewati', 'alasan');
        });
    }
}

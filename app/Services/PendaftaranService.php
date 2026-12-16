<?php

namespace App\Services;

use App\Exceptions\PendaftaranException;
use App\Models\Enrollment;
use App\Models\Training;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PendaftaranService
{
    /**
     * Daftarkan peserta. Seluruh aturan dicek di dalam transaksi dengan row lock
     * pada pelatihan, sehingga kuota tidak bisa terlampaui oleh pendaftaran bersamaan.
     *
     * @throws PendaftaranException
     */
    public function daftar(Training $training, User $user, ?string $passcode = null): Enrollment
    {
        return DB::transaction(function () use ($training, $user, $passcode) {
            $t = Training::whereKey($training->getKey())->lockForUpdate()->firstOrFail();

            if ($alasan = $t->alasanTidakBisaDaftar($user)) {
                throw new PendaftaranException($alasan);
            }

            if (Enrollment::where('training_id', $t->id)->where('user_id', $user->id)->exists()) {
                throw new PendaftaranException('Anda sudah terdaftar pada pelatihan ini.');
            }

            if ($t->isKhusus() && ! $t->passcodeCocok($passcode)) {
                throw new PendaftaranException('Passcode kelas khusus tidak sesuai.');
            }

            return Enrollment::create([
                'training_id' => $t->id,
                'user_id' => $user->id,
                'status_pendaftaran' => $t->perlu_verifikasi ? 'Menunggu Verifikasi' : 'Diterima',
            ]);
        });
    }
}

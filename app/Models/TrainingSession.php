<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
        'presensi_dibuka' => 'boolean',
        'wajib_kode' => 'boolean',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public static function kodeBaru(): string
    {
        // tanpa karakter yang mudah tertukar (0/O, 1/I)
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $kode = '';
        for ($i = 0; $i < 6; $i++) {
            $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
        }

        return $kode;
    }

    /**
     * Alasan presensi mandiri belum bisa dilakukan (null = bisa).
     * Terbuka otomatis pada rentang jam sesi; admin dapat membuka manual (abaikan jam) lewat presensi_dibuka.
     */
    public function alasanTutup(): ?string
    {
        if (! $this->tanggal->isToday()) {
            return 'Presensi hanya dapat dilakukan pada tanggal sesi (' . $this->tanggal->format('d-m-Y') . ').';
        }

        if ($this->presensi_dibuka) {
            return null; // dibuka manual oleh admin
        }

        if ($this->jam_mulai) {
            $now = now()->format('H:i:s');
            if ($now < $this->jam_mulai) {
                return 'Presensi dibuka pukul ' . substr($this->jam_mulai, 0, 5) . '.';
            }
            if ($this->jam_selesai && $now > $this->jam_selesai) {
                return 'Waktu presensi sesi ini sudah berakhir.';
            }

            return null; // dalam rentang jam sesi
        }

        return 'Presensi belum dibuka oleh admin.';
    }
}

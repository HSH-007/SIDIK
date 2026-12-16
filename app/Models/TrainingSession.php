<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSession extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'date',
        'presensi_dibuka' => 'boolean',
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

    /** Alasan presensi mandiri belum bisa dilakukan (null = bisa). */
    public function alasanTutup(): ?string
    {
        if (! $this->presensi_dibuka) {
            return 'Presensi sesi ini belum dibuka oleh admin.';
        }
        if (! $this->tanggal->isToday()) {
            return 'Presensi hanya dapat dilakukan pada tanggal sesi (' . $this->tanggal->format('d-m-Y') . ').';
        }

        $now = now()->format('H:i:s');
        if ($this->jam_mulai && $now < $this->jam_mulai) {
            return 'Sesi belum dimulai (mulai ' . substr($this->jam_mulai, 0, 5) . ').';
        }
        if ($this->jam_selesai && $now > $this->jam_selesai) {
            return 'Waktu presensi sesi ini sudah berakhir.';
        }

        return null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'jumlah_jp' => 'integer',
            'tanggal_terbit' => 'date',
            'tte_signed_at' => 'datetime',
            'diajukan_at' => 'datetime',
            'siap_terbit' => 'boolean',
        ];
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function penandatangan()
    {
        return $this->belongsTo(User::class, 'penandatangan_id');
    }

    public function persetujuan()
    {
        return $this->belongsTo(PersetujuanTte::class, 'persetujuan_tte_id');
    }

    public function ditandatangani(): bool
    {
        return $this->status_tte === 'Ditandatangani' && $this->siap_terbit;
    }

    public function urlVerifikasi(): string
    {
        return route('sertifikat.verifikasi', $this->tte_hash_token);
    }
}

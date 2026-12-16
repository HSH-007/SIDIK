<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdeKrenova extends Model
{
    public const STATUS = ['Diusulkan', 'Dikurasi', 'Dikembangkan', 'Masuk KRENOVA', 'Ditolak'];

    protected $table = 'ide_krenova';
    protected $guarded = ['id'];

    public function riwayat()
    {
        return $this->hasMany(IdeKrenovaRiwayat::class, 'ide_krenova_id')->latest('id');
    }

    public function pustaka()
    {
        return $this->belongsTo(Pustaka::class);
    }

    public function pengusul()
    {
        return $this->belongsTo(User::class, 'diusulkan_oleh');
    }

    public function kurator()
    {
        return $this->belongsTo(User::class, 'dikurasi_oleh');
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }
}

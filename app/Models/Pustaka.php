<?php

namespace App\Models;

use App\Models\Concerns\Klasifikasi;
use Illuminate\Database\Eloquent\Model;

class Pustaka extends Model
{
    use Klasifikasi;

    public const KATEGORI = ['Modul Diklat', 'Regulasi', 'Jurnal/Kajian', 'Inovasi KRENOVA', 'Arsip Pelatihan'];
    public const JENIS_ARSIP = ['prajabatan', 'kepemimpinan', 'teknis', 'lainnya'];

    protected $table = 'pustakas';
    protected $guarded = ['id'];
    protected $casts = ['potensi_krenova' => 'boolean', 'terbuka_umum' => 'boolean'];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function category()
    {
        return $this->belongsTo(TrainingCategory::class, 'category_id');
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function ideKrenova()
    {
        return $this->hasMany(IdeKrenova::class, 'pustaka_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdeKrenovaRiwayat extends Model
{
    protected $table = 'ide_krenova_riwayat';
    protected $guarded = ['id'];

    public function ide()
    {
        return $this->belongsTo(IdeKrenova::class, 'ide_krenova_id');
    }

    public function pelaku()
    {
        return $this->belongsTo(User::class, 'oleh');
    }
}

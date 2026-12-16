<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisiMisiDaerah extends Model
{
    protected $table = 'visi_misi_daerah';
    protected $guarded = ['id'];
    protected $casts = ['is_active' => 'boolean'];

    public function trainings()
    {
        return $this->morphedByMany(Training::class, 'item', 'visi_misi_item');
    }

    public function pustakas()
    {
        return $this->morphedByMany(Pustaka::class, 'item', 'visi_misi_item');
    }
}

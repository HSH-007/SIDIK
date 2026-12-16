<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanNasional extends Model
{
    protected $table = 'tujuan_nasional';
    protected $guarded = ['id'];
    protected $casts = ['is_active' => 'boolean'];

    public function trainings()
    {
        return $this->morphedByMany(Training::class, 'item', 'tujuan_nasional_item');
    }

    public function pustakas()
    {
        return $this->morphedByMany(Pustaka::class, 'item', 'tujuan_nasional_item');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    public const TIPE = ['Pretest', 'Posttest'];
    public const OPSI = ['A', 'B', 'C', 'D'];

    protected $guarded = ['id'];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}

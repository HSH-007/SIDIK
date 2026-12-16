<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAttempt extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'soal_order' => 'array',
        'jawaban' => 'array',
        'nilai' => 'float',
        'mulai_at' => 'datetime',
        'selesai_at' => 'datetime',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }
}

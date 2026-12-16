<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    public const STATUS = ['Hadir', 'Izin', 'Alpha'];

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_presensi' => 'date',
        'waktu_hadir' => 'datetime',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function session()
    {
        return $this->belongsTo(TrainingSession::class, 'training_session_id');
    }
}

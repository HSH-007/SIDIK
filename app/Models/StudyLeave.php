<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyLeave extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'rencana_mulai' => 'date',
        'rencana_selesai' => 'date',
        'tte_approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function documents()
    {
        return $this->hasMany(StudyLeaveDocument::class);
    }

    public function logs()
    {
        return $this->hasMany(StudyLeaveLog::class)->latest();
    }
}
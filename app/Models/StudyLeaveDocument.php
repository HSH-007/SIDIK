<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyLeaveDocument extends Model
{
    protected $guarded = ['id'];

    public function studyLeave()
    {
        return $this->belongsTo(StudyLeave::class);
    }
}
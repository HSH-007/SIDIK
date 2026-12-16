<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyLeaveLog extends Model
{
    protected $guarded = ['id'];

    public function studyLeave()
    {
        return $this->belongsTo(StudyLeave::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
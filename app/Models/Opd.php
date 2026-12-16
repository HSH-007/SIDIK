<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    protected $fillable = ['kode_opd', 'nama_opd', 'singkatan', 'kategori_unit', 'api_endpoint', 'is_active'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }

    public function studyLeaves()
    {
        return $this->hasMany(StudyLeave::class);
    }
}
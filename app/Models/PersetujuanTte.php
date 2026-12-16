<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersetujuanTte extends Model
{
    protected $table = 'persetujuan_tte';
    protected $guarded = ['id'];
    protected $casts = ['tte_signed_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    public function penandatangan()
    {
        return $this->belongsTo(User::class, 'penandatangan_id');
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class, 'persetujuan_tte_id');
    }
}

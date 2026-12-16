<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleCompletion extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['selesai_at' => 'datetime'];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function module()
    {
        return $this->belongsTo(TrainingModule::class, 'training_module_id');
    }
}

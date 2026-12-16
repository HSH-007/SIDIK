<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingModule extends Model
{
    public const TIPE = ['PDF', 'Video', 'Link', 'Teks'];

    protected $table = 'training_modules';
    protected $guarded = ['id'];
    protected $casts = ['urutan' => 'integer', 'durasi_menit' => 'integer'];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function completions()
    {
        return $this->hasMany(ModuleCompletion::class);
    }

    /** URL embed aman untuk YouTube/Vimeo; null bila bukan penyedia yang dikenal. */
    public function embedUrl(): ?string
    {
        if ($this->tipe_konten !== 'Video' || ! $this->konten_atau_url) {
            return null;
        }
        $u = $this->konten_atau_url;

        if (preg_match('#(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $u, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1];
        }
        if (preg_match('#vimeo\.com/(?:video/)?(\d+)#', $u, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return null;
    }
}

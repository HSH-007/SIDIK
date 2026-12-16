<?php

namespace App\Models\Concerns;

use App\Models\Opd;
use App\Models\TujuanNasional;
use App\Models\VisiMisiDaerah;
use Illuminate\Database\Eloquent\Builder;

/**
 * Klasifikasi materi: Tujuan Nasional, Visi-Misi Daerah, Perangkat Daerah.
 * Dipakai oleh Training dan Pustaka (pivot polimorfik 'item').
 */
trait Klasifikasi
{
    public function tujuanNasional()
    {
        return $this->morphToMany(TujuanNasional::class, 'item', 'tujuan_nasional_item');
    }

    public function visiMisi()
    {
        return $this->morphToMany(VisiMisiDaerah::class, 'item', 'visi_misi_item');
    }

    public function perangkatDaerah()
    {
        return $this->morphToMany(Opd::class, 'item', 'opd_item');
    }

    /**
     * Filter: ['category_id'=>, 'tujuan_nasional_id'=>, 'visi_misi_id'=>, 'opd_id'=>] (nilai tunggal atau array).
     */
    public function scopeKlasifikasi(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['category_id'] ?? null, fn ($q, $v) => $q->whereIn('category_id', (array) $v))
            ->when($f['tujuan_nasional_id'] ?? null, fn ($q, $v) => $q->whereHas('tujuanNasional', fn ($r) => $r->whereIn('tujuan_nasional.id', (array) $v)))
            ->when($f['visi_misi_id'] ?? null, fn ($q, $v) => $q->whereHas('visiMisi', fn ($r) => $r->whereIn('visi_misi_daerah.id', (array) $v)))
            ->when($f['opd_id'] ?? null, fn ($q, $v) => $q->whereHas('perangkatDaerah', fn ($r) => $r->whereIn('opds.id', (array) $v)));
    }
}

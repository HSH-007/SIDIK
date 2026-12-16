<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel referensi klasifikasi materi (dikelola Superadmin):
 *  - tujuan_nasional  : Tujuan Nasional / agenda nasional
 *  - visi_misi_daerah : Visi, Misi, Program Prioritas daerah (per periode RPJMD)
 *  - Perangkat Daerah memakai tabel `opds` yang sudah ada.
 *
 * Pivot polimorfik (item_type: training | pustaka) agar pelatihan DAN pustaka
 * dapat difilter dengan skema yang sama.
 */
return new class extends Migration {
    private array $pivots = [
        'tujuan_nasional_item' => ['tujuan_nasional_id', 'tujuan_nasional'],
        'visi_misi_item'       => ['visi_misi_daerah_id', 'visi_misi_daerah'],
        'opd_item'             => ['opd_id', 'opds'],
    ];

    public function up(): void
    {
        Schema::create('tujuan_nasional', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('sumber')->default('Pembukaan UUD 1945'); // mis. Asta Cita, RPJMN
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('visi_misi_daerah', function (Blueprint $table) {
            $table->id();
            $table->string('jenis', 30); // Visi | Misi | Program Prioritas
            $table->string('kode', 30);  // mis. Misi 1
            $table->text('uraian');
            $table->year('periode_mulai');
            $table->year('periode_akhir');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['jenis', 'kode', 'periode_mulai'], 'visi_misi_unik');
        });

        foreach ($this->pivots as $name => [$fk, $refTable]) {
            Schema::create($name, function (Blueprint $table) use ($name, $fk, $refTable) {
                $table->id();
                $table->foreignId($fk)->constrained($refTable)->cascadeOnDelete();
                $table->string('item_type', 30); // training | pustaka (morph map)
                $table->unsignedBigInteger('item_id');
                $table->unique([$fk, 'item_type', 'item_id'], $name . '_uq');
                $table->index(['item_type', 'item_id'], $name . '_item_idx');
            });
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->pivots) as $name) {
            Schema::dropIfExists($name);
        }
        Schema::dropIfExists('visi_misi_daerah');
        Schema::dropIfExists('tujuan_nasional');
    }
};

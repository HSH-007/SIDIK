<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pustaka_arsip', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('jenis_pelatihan'); // prajabatan_latsar | kepemimpinan | lainnya
            $table->year('tahun');
            $table->string('kategori_materi')->nullable();
            $table->string('perangkat_daerah')->nullable();
            $table->text('ringkasan');
            $table->boolean('potensi_krenova')->default(false);
            $table->string('ide_krenova')->nullable();
            $table->string('dokumen_path')->nullable();
            $table->timestamps();
        });

        Schema::create('ide_krenova', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pustaka_arsip_id')->nullable()->constrained('pustaka_arsip')->nullOnDelete();
            $table->foreignId('diusulkan_oleh')->constrained('users')->cascadeOnDelete();
            $table->string('judul_ide');
            $table->string('sumber_arsip');
            $table->string('opd')->nullable();
            $table->text('masalah');
            $table->text('gagasan');
            $table->string('status_kurasi')->default('Tahap Kurasi / Pengembangan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ide_krenova');
        Schema::dropIfExists('pustaka_arsip');
    }
};
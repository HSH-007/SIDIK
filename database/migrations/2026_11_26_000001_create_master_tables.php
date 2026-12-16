<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('opds', function (Blueprint $table) {
            $table->id();
            $table->string('kode_opd')->unique();
            $table->string('nama_opd');
            $table->string('singkatan')->nullable();
            $table->string('kategori_unit')->default('Dinas'); // Sekretariat, Inspektorat, Dinas, Badan, Kapanewon, RSUD
            $table->string('api_endpoint')->nullable(); // Endpoint sinkronisasi pegawai per OPD
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('training_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->string('slug')->unique();
            $table->string('deskripsi')->nullable();
            $table->string('icon')->default('bx-book');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_categories');
        Schema::dropIfExists('opds');
    }
};
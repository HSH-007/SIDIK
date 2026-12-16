<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('ide_krenova')) {
            Schema::create('ide_krenova', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pustaka_id')->nullable()->constrained('pustakas')->nullOnDelete();
                $table->foreignId('diusulkan_oleh')->constrained('users')->cascadeOnDelete();
                $table->string('judul_ide');
                $table->string('sumber_arsip');
                $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete();
                $table->text('masalah');
                $table->text('gagasan');
                $table->string('status_kurasi')->default('Tahap Kurasi / Pengembangan');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ide_krenova');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->text('penjelasan')->nullable()->after('kunci_jawaban');
            $table->index(['training_id', 'tipe']);
        });

        Schema::table('trainings', function (Blueprint $table) {
            $table->unsignedSmallInteger('durasi_tes_menit')->nullable()->after('kkm_posttest');   // null = tanpa batas waktu
            $table->unsignedTinyInteger('maks_percobaan_posttest')->default(3)->after('durasi_tes_menit');
            $table->boolean('acak_soal')->default(true)->after('maks_percobaan_posttest');
            $table->unsignedTinyInteger('min_kehadiran_persen')->default(75)->after('acak_soal'); // berlaku bila ada sesi
        });

        // Satu baris = satu percobaan tes oleh satu peserta
        Schema::create('assessment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->string('tipe', 10);                    // Pretest | Posttest
            $table->json('soal_order');                    // id soal sesuai urutan tampil
            $table->json('jawaban')->nullable();           // {soal_id: 'A'..'D'}
            $table->unsignedSmallInteger('total');
            $table->unsignedSmallInteger('benar')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->timestamp('mulai_at');
            $table->timestamp('selesai_at')->nullable();
            $table->timestamps();
            $table->index(['enrollment_id', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_attempts');
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropColumn(['durasi_tes_menit', 'maks_percobaan_posttest', 'acak_soal', 'min_kehadiran_persen']);
        });
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropIndex(['training_id', 'tipe']);
            $table->dropColumn('penjelasan');
        });
    }
};

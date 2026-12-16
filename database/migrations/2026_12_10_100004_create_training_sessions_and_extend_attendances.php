<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Sesi/pertemuan per pelatihan; peserta presensi memakai kode sesi
        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->string('judul');
            $table->date('tanggal');
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('kode_presensi', 8);
            $table->boolean('presensi_dibuka')->default(false);
            $table->timestamps();
            $table->index(['training_id', 'tanggal']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('training_session_id')->nullable()->after('enrollment_id')
                ->constrained('training_sessions')->cascadeOnDelete();
            $table->string('metode', 10)->default('Manual')->after('status_kehadiran'); // Mandiri | Manual
            $table->foreignId('dicatat_oleh')->nullable()->after('metode')
                ->constrained('users')->nullOnDelete();
            $table->unique(['enrollment_id', 'training_session_id'], 'attendances_enrollment_session_uq');
        });

        // Izin/Alpha tidak punya waktu hadir; kolom lama dibuat longgar
        Schema::table('attendances', function (Blueprint $table) {
            $table->timestamp('waktu_hadir')->nullable()->change();
            $table->date('tanggal_presensi')->nullable()->change();
            $table->string('sesi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_enrollment_session_uq');
            $table->dropConstrainedForeignId('training_session_id');
            $table->dropConstrainedForeignId('dicatat_oleh');
            $table->dropColumn('metode');
        });
        Schema::dropIfExists('training_sessions');
    }
};

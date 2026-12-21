<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            // Tautan acara: hanya tampil di Ruang Belajar untuk peserta yang sudah diterima
            $table->string('link_materi', 500)->nullable()->after('lokasi_atau_link');
            $table->string('link_virtual_background', 500)->nullable()->after('link_materi');
            $table->string('link_youtube', 500)->nullable()->after('link_virtual_background');
            $table->string('link_meeting', 500)->nullable()->after('link_youtube');      // Zoom / Google Meet
            $table->string('meeting_info', 255)->nullable()->after('link_meeting');      // ID rapat & sandi
            // true = Pretest, Posttest & Evaluasi baru dibuka setelah acara selesai
            $table->boolean('tes_setelah_acara')->default(false)->after('materi_wajib_sebelum_posttest');
        });

        Schema::table('training_sessions', function (Blueprint $table) {
            // false = tombol absen saja (tanpa kode)
            $table->boolean('wajib_kode')->default(true)->after('presensi_dibuka');
        });
    }

    public function down(): void
    {
        Schema::table('training_sessions', function (Blueprint $table) {
            $table->dropColumn('wajib_kode');
        });
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropColumn(['link_materi', 'link_virtual_background', 'link_youtube', 'link_meeting', 'meeting_info', 'tes_setelah_acara']);
        });
    }
};

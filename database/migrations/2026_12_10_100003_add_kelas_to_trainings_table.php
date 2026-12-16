<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            // Umum = terbuka sesuai target peserta; Khusus = wajib passcode + kuota
            $table->string('kategori_kelas', 10)->default('Umum')->after('target_peserta');
            // true = pendaftar masuk 'Menunggu Verifikasi' (diverifikasi admin); false = langsung 'Diterima'
            $table->boolean('perlu_verifikasi')->default(false)->after('passcode');
            $table->index(['status', 'kategori_kelas']);
        });

        // passcode disimpan terenkripsi (cast 'encrypted') -> butuh kolom lebih panjang
        Schema::table('trainings', function (Blueprint $table) {
            $table->text('passcode')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropIndex(['status', 'kategori_kelas']);
            $table->dropColumn(['kategori_kelas', 'perlu_verifikasi']);
            $table->string('passcode')->nullable()->change();
        });
    }
};

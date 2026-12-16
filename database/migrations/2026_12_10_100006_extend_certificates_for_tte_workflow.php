<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->text('catatan_tte')->nullable()->after('status_tte');
            $table->timestamp('diajukan_at')->nullable()->after('siap_terbit');
            $table->foreignId('dibuat_oleh')->nullable()->after('diajukan_at')->constrained('users')->nullOnDelete();
        });

        // Satu pengajuan sertifikat per peserta
        Schema::table('persetujuan_tte', function (Blueprint $table) {
            $table->unique(['enrollment_id', 'jenis_dokumen'], 'persetujuan_enrollment_jenis_uq');
        });

        // Penomoran berurutan per OPD per tahun (dikunci saat penandatanganan)
        Schema::create('sertifikat_counters', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun');
            $table->foreignId('opd_id')->constrained('opds')->cascadeOnDelete();
            $table->unsignedInteger('terakhir')->default(0);
            $table->timestamps();
            $table->unique(['tahun', 'opd_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikat_counters');
        Schema::table('persetujuan_tte', function (Blueprint $table) {
            $table->dropUnique('persetujuan_enrollment_jenis_uq');
        });
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dibuat_oleh');
            $table->dropColumn(['catatan_tte', 'diajukan_at']);
        });
    }
};

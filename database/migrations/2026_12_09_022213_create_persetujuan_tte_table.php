<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('persetujuan_tte')) {
            Schema::create('persetujuan_tte', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
                $table->foreignId('enrollment_id')->nullable()->constrained('enrollments')->nullOnDelete();
                $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete();
                $table->string('jenis_dokumen'); // sertifikat | penugasan_pelatihan | pengajuan_kelas_khusus
                $table->enum('status_tte', ['Menunggu TTE', 'Ditandatangani', 'Ditolak'])->default('Menunggu TTE');
                $table->foreignId('penandatangan_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('catatan_tte')->nullable();
                $table->timestamp('tte_signed_at')->nullable();
                $table->timestamps();

                $table->index(['opd_id', 'status_tte']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('persetujuan_tte');
    }
};
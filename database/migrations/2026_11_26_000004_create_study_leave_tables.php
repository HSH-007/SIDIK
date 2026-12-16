<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('study_leaves', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_registrasi')->unique(); // Contoh: TB/2026/KLP/001
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('opd_id')->constrained('opds');
            $table->enum('jenjang_studi', ['D4', 'S1', 'S2', 'S3', 'Spesialis']);
            $table->enum('jenis_pendanaan', ['APBD', 'APBN/Beasiswa', 'Mandiri']);
            $table->string('universitas_tujuan');
            $table->string('program_studi');
            $table->string('akreditasi_prodi', 10);
            $table->date('rencana_mulai');
            $table->date('rencana_selesai');
            $table->enum('status_pengajuan', [
                'Draft',
                'Menunggu Verifikasi OPD',
                'Verifikasi BKPSDM',
                'Perlu Perbaikan',
                'Menunggu TTE SK',
                'Disetujui / Aktif Studi',
                'Ditolak',
                'Selesai Studi'
            ])->default('Draft');
            $table->text('catatan_verifikasi')->nullable();
            $table->string('nomor_sk')->nullable();
            $table->string('file_sk_tte')->nullable();
            $table->timestamp('tte_approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('study_leave_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_leave_id')->constrained('study_leaves')->cascadeOnDelete();
            $table->string('jenis_dokumen'); // SK CPNS/PNS, SKP 2 Tahun, Ijazah, Rekomendasi Atasan, LoA, Proposal
            $table->string('file_path');
            $table->enum('status_verifikasi', ['Belum Diverifikasi', 'Lolos Verifikasi', 'Perlu Diperbaiki'])->default('Belum Diverifikasi');
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('study_leave_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_leave_id')->constrained('study_leaves')->cascadeOnDelete();
            $table->foreignId('actor_id')->constrained('users');
            $table->string('aktivitas');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_leave_logs');
        Schema::dropIfExists('study_leave_documents');
        Schema::dropIfExists('study_leaves');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('training_categories')->cascadeOnDelete();
            $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete(); // Penyelenggara
            $table->foreignId('created_by')->constrained('users');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->enum('jenis_pelatihan', ['Mandiri', 'Webinar', 'Pelatihan Teknis', 'Klasikal', 'Blended']);
            $table->enum('target_peserta', ['ASN', 'Umum', 'Semua'])->default('Semua');
            $table->text('deskripsi');
            $table->text('tujuan_kompetensi')->nullable();
            $table->integer('total_jp')->default(0); // Jam Pelajaran
            $table->integer('kuota')->default(0); // 0 = tidak terbatas
            $table->string('passcode')->nullable(); // Kode masuk pelatihan tertutup
            $table->decimal('kkm_posttest', 5, 2)->default(70.00);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('lokasi_atau_link')->nullable();
            $table->string('thumbnail')->nullable();
            $table->enum('status', ['Draft', 'Dibuka', 'Berlangsung', 'Selesai', 'Arsip'])->default('Draft');
            $table->timestamps();
        });

        Schema::create('training_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->integer('urutan')->default(1);
            $table->string('judul_materi');
            $table->enum('tipe_konten', ['PDF', 'Video', 'Link', 'Teks']);
            $table->text('konten_atau_url')->nullable();
            $table->string('file_path')->nullable();
            $table->integer('durasi_menit')->default(30);
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status_pendaftaran', ['Menunggu Verifikasi', 'Diterima', 'Ditolak', 'Lulus', 'Tidak Lulus'])->default('Menunggu Verifikasi');
            $table->integer('progres_persen')->default(0);
            $table->decimal('nilai_pretest', 5, 2)->nullable();
            $table->decimal('nilai_posttest', 5, 2)->nullable();
            $table->boolean('sudah_evaluasi')->default(false);
            $table->text('catatan_verifikator')->nullable();
            $table->timestamps();

            $table->unique(['training_id', 'user_id']);
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->date('tanggal_presensi');
            $table->string('sesi')->default('Sesi Utama');
            $table->timestamp('waktu_hadir');
            $table->enum('status_kehadiran', ['Hadir', 'Izin', 'Alpha'])->default('Hadir');
            $table->timestamps();
        });

        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->enum('tipe', ['Pretest', 'Posttest']);
            $table->text('pertanyaan');
            $table->string('opsi_a');
            $table->string('opsi_b');
            $table->string('opsi_c');
            $table->string('opsi_d');
            $table->enum('kunci_jawaban', ['A', 'B', 'C', 'D']);
            $table->timestamps();
        });

        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->unique()->constrained('enrollments')->cascadeOnDelete();
            $table->tinyInteger('rating_materi'); // 1 - 5
            $table->tinyInteger('rating_narasumber'); // 1 - 5
            $table->tinyInteger('rating_penyelenggaraan'); // 1 - 5
            $table->text('saran_masukan')->nullable();
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->unique()->constrained('enrollments')->cascadeOnDelete();
            $table->string('nomor_sertifikat')->unique();
            $table->integer('jumlah_jp');
            $table->date('tanggal_terbit');
            $table->enum('status_tte', ['Menunggu TTE', 'Ditandatangani', 'Ditolak'])->default('Menunggu TTE');
            $table->foreignId('penandatangan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('tte_signed_at')->nullable();
            $table->string('tte_hash_token')->nullable()->unique(); // Verifikasi QR Code
            $table->string('file_sertifikat')->nullable();
            $table->timestamps();
        });

        Schema::create('pustakas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->string('judul');
            $table->enum('kategori_pustaka', ['Modul Diklat', 'Regulasi', 'Jurnal/Kajian', 'Inovasi KRENOVA']);
            $table->string('penulis_atau_inovator');
            $table->year('tahun_terbit');
            $table->text('ringkasan')->nullable();
            $table->string('file_dokumen')->nullable();
            $table->string('tautan_eksternal')->nullable(); // Tautan ke portal KRENOVA BAPPERIDA
            $table->integer('jumlah_unduhan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pustakas');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('training_modules');
        Schema::dropIfExists('trainings');
    }
};
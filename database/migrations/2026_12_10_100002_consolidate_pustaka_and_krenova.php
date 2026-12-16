<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menyatukan Pustaka & KRENOVA:
 *  - `pustakas` = satu-satunya tabel pustaka/arsip (pustaka_arsip dihapus).
 *  - `ide_krenova` = satu definisi, relasi ke pustakas.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('ide_krenova');   // skema lama bentrok (dibuat dua kali)
        Schema::dropIfExists('pustaka_arsip'); // digantikan pustakas

        Schema::table('pustakas', function (Blueprint $table) {
            // enum -> string agar kategori bisa bertambah (mis. 'Arsip Pelatihan')
            $table->string('kategori_pustaka', 50)->change();
        });

        Schema::table('pustakas', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('kategori_pustaka')
                ->constrained('training_categories')->nullOnDelete();   // Kategori Materi
            $table->foreignId('opd_id')->nullable()->after('category_id')
                ->constrained('opds')->nullOnDelete();                  // Perangkat Daerah pemilik
            $table->foreignId('training_id')->nullable()->after('opd_id')
                ->constrained('trainings')->nullOnDelete();             // Pelatihan sumber arsip
            $table->string('jenis_arsip', 40)->nullable()->after('training_id'); // prajabatan | kepemimpinan | teknis | lainnya
            if (! Schema::hasColumn('pustakas', 'potensi_krenova')) {
                $table->boolean('potensi_krenova')->default(false)->after('jenis_arsip');
            }
            if (Schema::hasColumn('pustakas', 'ide_krenova')) {
                $table->dropColumn('ide_krenova'); // digantikan tabel ide_krenova
            }
            $table->index(['kategori_pustaka', 'tahun_terbit']);
            $table->index('potensi_krenova');
        });

        Schema::create('ide_krenova', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pustaka_id')->nullable()->constrained('pustakas')->nullOnDelete();
            $table->foreignId('diusulkan_oleh')->constrained('users')->cascadeOnDelete();
            $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete();
            $table->string('judul_ide');
            $table->string('sumber_arsip');
            $table->text('masalah');
            $table->text('gagasan');
            $table->string('status_kurasi', 40)->default('Diusulkan'); // Diusulkan | Dikurasi | Dikembangkan | Diteruskan ke BAPPERIDA | Ditolak
            $table->text('catatan_kurasi')->nullable();
            $table->foreignId('dikurasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('status_kurasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ide_krenova');

        Schema::table('pustakas', function (Blueprint $table) {
            $table->dropIndex(['kategori_pustaka', 'tahun_terbit']);
            $table->dropIndex(['potensi_krenova']);
            $table->dropConstrainedForeignId('category_id');
            $table->dropConstrainedForeignId('opd_id');
            $table->dropConstrainedForeignId('training_id');
            $table->dropColumn(['jenis_arsip', 'potensi_krenova']);
            $table->string('ide_krenova')->nullable();
        });
    }
};

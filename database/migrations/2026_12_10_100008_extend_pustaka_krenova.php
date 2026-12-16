<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pustakas', function (Blueprint $table) {
            // false = hanya pegawai (ASN/Admin/Kepala); true = peserta umum juga boleh melihat/mengunduh
            $table->boolean('terbuka_umum')->default(false)->after('potensi_krenova');
        });

        // Jejak kurasi ide KRENOVA (siapa mengubah status, kapan, catatan apa)
        Schema::create('ide_krenova_riwayat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ide_krenova_id')->constrained('ide_krenova')->cascadeOnDelete();
            $table->string('status_kurasi', 40);
            $table->text('catatan')->nullable();
            $table->foreignId('oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('ide_krenova_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ide_krenova_riwayat');
        Schema::table('pustakas', function (Blueprint $table) {
            $table->dropColumn('terbuka_umum');
        });
    }
};

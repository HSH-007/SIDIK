<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('module_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->foreignId('training_module_id')->constrained('training_modules')->cascadeOnDelete();
            $table->timestamp('selesai_at');
            $table->timestamps();
            $table->unique(['enrollment_id', 'training_module_id'], 'module_completions_uq');
        });

        Schema::table('trainings', function (Blueprint $table) {
            // true = Post-test baru terbuka setelah seluruh materi ditandai selesai
            $table->boolean('materi_wajib_sebelum_posttest')->default(false)->after('min_kehadiran_persen');
        });

        Schema::table('training_modules', function (Blueprint $table) {
            $table->index(['training_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::table('training_modules', function (Blueprint $table) {
            $table->dropIndex(['training_id', 'urutan']);
        });
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropColumn('materi_wajib_sebelum_posttest');
        });
        Schema::dropIfExists('module_completions');
    }
};

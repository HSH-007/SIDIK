<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'persetujuan_tte_id')) {
                $table->foreignId('persetujuan_tte_id')
                    ->nullable()
                    ->after('enrollment_id')
                    ->constrained('persetujuan_tte')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('certificates', 'siap_terbit')) {
                $table->boolean('siap_terbit')->default(false)->after('status_tte');
            }
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'persetujuan_tte_id')) {
                $table->dropConstrainedForeignId('persetujuan_tte_id');
            }
            if (Schema::hasColumn('certificates', 'siap_terbit')) {
                $table->dropColumn('siap_terbit');
            }
        });
    }
};

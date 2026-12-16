<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('opd_id')->nullable()->after('id')->constrained('opds')->nullOnDelete();
            $table->string('nip', 18)->unique()->nullable()->after('name');
            $table->string('nik', 16)->unique()->nullable()->after('nip');
            $table->string('jabatan')->nullable()->after('nik');
            $table->string('pangkat_golongan')->nullable()->after('jabatan');
            $table->string('no_hp')->nullable()->after('email');
            $table->enum('role', ['asn', 'umum', 'admin_opd', 'superadmin', 'kepala_opd'])->default('asn')->after('password');
            $table->string('google_id')->nullable()->unique()->after('role');
            $table->string('avatar')->nullable()->after('google_id');
            $table->boolean('is_active')->default(true)->after('avatar');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['opd_id']);
            $table->dropColumn([
                'opd_id', 'nip', 'nik', 'jabatan', 'pangkat_golongan',
                'no_hp', 'role', 'google_id', 'avatar', 'is_active'
            ]);
        });
    }
};
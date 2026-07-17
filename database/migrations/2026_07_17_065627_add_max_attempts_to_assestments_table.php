<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Batas percobaan tes — pengaturan master, berlaku untuk SEMUA siswa.
 * Admin bisa menaikkan nilai ini (mis. saat kunjungan sekolah) agar
 * siswa yang sudah kehabisan jatah bisa mengerjakan lagi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assestments', function (Blueprint $table) {
            $table->unsignedSmallInteger('max_attempts')->default(2)->after('duration_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('assestments', function (Blueprint $table) {
            $table->dropColumn('max_attempts');
        });
    }
};

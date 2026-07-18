<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Masa berlaku bonus percobaan per sekolah.
 * NULL  = bonus berlaku tanpa batas waktu (harus direset manual).
 * Terisi = bonus otomatis mati setelah tanggal ini terlewati —
 *          admin tidak perlu ingat untuk mereset setelah event kunjungan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->timestamp('extra_attempts_until')->nullable()->after('extra_attempts');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('extra_attempts_until');
        });
    }
};

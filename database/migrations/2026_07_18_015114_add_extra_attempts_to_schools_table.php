<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bonus percobaan tes per sekolah, untuk event kunjungan sekolah.
 * Batas efektif siswa = assestments.max_attempts (global) + schools.extra_attempts.
 * Reset ke 0 setelah event selesai — riwayat sesi tetap terhitung sehingga
 * jatah yang sudah terpakai tidak bisa dipakai ulang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->unsignedSmallInteger('extra_attempts')->default(0)->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('extra_attempts');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sebelumnya (assessment_id, user_id) unique — memaksa hapus sesi lama saat retest,
 * sehingga riwayat hasil siswa hilang. Sekarang boleh banyak sesi per siswa;
 * sesi "aktif" ditentukan oleh status in_progress/pending terbaru.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_sessions', function (Blueprint $table) {
            $table->dropUnique(['assessment_id', 'user_id']);
            $table->index(['assessment_id', 'user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('student_sessions', function (Blueprint $table) {
            $table->dropIndex(['assessment_id', 'user_id', 'status']);
            $table->unique(['assessment_id', 'user_id']);
        });
    }
};

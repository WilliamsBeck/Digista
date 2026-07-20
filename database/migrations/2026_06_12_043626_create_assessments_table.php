<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel konfigurasi assestment (sesi ujian).
     * Admin dapat membuat multiple assestment dengan waktu dan soal berbeda.
     *
     * Kolom waktu:
     *   - duration_minutes  : batas waktu pengerjaan per siswa (timer countdown)
     *   - opens_at / closes_at : window waktu assestment bisa diakses
     */
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->boolean('is_active')->default(false);
            $table->boolean('randomize_questions')->default(false);  // acak urutan soal
            $table->boolean('randomize_options')->default(false);    // acak urutan pilihan jawaban
            $table->timestamp('opens_at')->nullable();
            $table->timestamp('closes_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel sesi pengerjaan siswa.
     * Satu siswa hanya boleh punya 1 sesi aktif per assessment.
     *
     * Alur status:
     *   'pending'     → siswa belum mulai
     *   'in_progress' → siswa sedang mengerjakan (timer berjalan)
     *   'submitted'   → siswa submit manual
     *   'expired'     → waktu habis, auto-submit
     *
     * Skor disimpan langsung (bukan computed) agar:
     *   - laporan cepat tanpa recalculate
     *   - skor tidak berubah meski admin edit soal/jawaban setelah assessment selesai
     *
     * Kolom skor:
     *   - score_ld/lk/ct/dps : skor per kompetensi, sudah dinormalisasi 0-100
     *   - final_score         : skor akhir gabungan (competency×0.70 + interest×0.30)
     */
    public function up(): void
    {
        Schema::create('student_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')
                  ->constrained('assessments')
                  ->restrictOnDelete();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->enum('status', ['pending', 'in_progress', 'submitted', 'expired'])
                  ->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            // Skor per kompetensi (0.00 - 100.00), null = belum dihitung
            $table->decimal('score_ld',  6, 2)->nullable();
            $table->decimal('score_lk',  6, 2)->nullable();
            $table->decimal('score_ct',  6, 2)->nullable();
            $table->decimal('score_dps', 6, 2)->nullable();

            // Skor minat RIASEC (opsional, dari kuesioner terpisah)
            $table->decimal('interest_score', 6, 2)->nullable();

            // Skor akhir final (competency×0.70 + interest×0.30)
            $table->decimal('final_score', 6, 2)->nullable();

            $table->timestamps();

            // Satu siswa hanya boleh submit 1x per assessment
            $table->unique(['assessment_id', 'user_id']);
            $table->index(['assessment_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_sessions');
    }
};
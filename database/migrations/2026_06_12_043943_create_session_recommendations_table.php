<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel hasil rekomendasi jurusan per sesi siswa.
     * Satu sesi bisa menghasilkan rekomendasi ke banyak program studi,
     * masing-masing dengan skor yang berbeda.
     *
     * rank = urutan rekomendasi (1 = paling direkomendasikan)
     *
     * Rumus skor per program studi:
     *   competency_score = (LD×w_ld) + (LK×w_lk) + (CT×w_ct) + (DPS×w_dps)
     *   final_score      = (competency_score × 0.70) + (interest_score × 0.30)
     */
    public function up(): void
    {
        Schema::create('session_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')
                  ->constrained('student_sessions')
                  ->cascadeOnDelete();
            $table->foreignId('study_program_id')
                  ->constrained('study_programs')
                  ->restrictOnDelete();
            $table->decimal('competency_score', 6, 2);   // skor murni dari kompetensi
            $table->decimal('interest_score',   6, 2)->nullable();
            $table->decimal('final_score',      6, 2);   // skor gabungan akhir
            $table->unsignedTinyInteger('rank'); // 1 = terbaik
            $table->enum('label', [
                'sangat_direkomendasikan',   // 85-100
                'direkomendasikan',          // 70-84
                'cukup_sesuai',              // 55-69
                'perlu_eksplorasi',          // <55
            ]);
            $table->timestamps();

            $table->unique(['session_id', 'study_program_id']);
            $table->index(['session_id', 'rank']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_recommendations');
    }
};
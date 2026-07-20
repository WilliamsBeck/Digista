<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel rekaman jawaban siswa per soal.
     *
     * Setiap baris = 1 jawaban siswa untuk 1 soal dalam 1 sesi.
     * Constraint unique (session_id, question_id) memastikan
     * setiap soal hanya dijawab sekali per sesi.
     *
     * Kolom denormalisasi (snapshot):
     *   - competency_id_snapshot : competency dari answer_option saat jawab
     *   - weight_snapshot         : weight dari answer_option saat jawab
     *
     * Snapshot ini penting agar skor tetap akurat meski admin
     * mengubah mapping kompetensi/bobot di answer_options setelah assessment selesai.
     */
    public function up(): void
    {
        Schema::create('student_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')
                  ->constrained('student_sessions')
                  ->cascadeOnDelete();
            $table->foreignId('question_id')
                  ->constrained('questions')
                  ->restrictOnDelete();
            $table->foreignId('answer_option_id')
                  ->constrained('answer_options')
                  ->restrictOnDelete();

            // Snapshot nilai saat jawaban direkam
            $table->unsignedBigInteger('competency_id_snapshot');
            $table->decimal('weight_snapshot', 5, 2);

            $table->timestamp('answered_at')->useCurrent();
            $table->timestamps();

            // Satu soal hanya boleh dijawab sekali per sesi
            $table->unique(['session_id', 'question_id']);
            $table->index(['session_id', 'competency_id_snapshot']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_answers');
    }
};
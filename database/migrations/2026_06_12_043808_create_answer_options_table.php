<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pilihan jawaban — INTI dari sistem scoring.
     *
     * Setiap baris = 1 opsi jawaban (A/B/C/D) dari sebuah soal.
     * Tidak ada "jawaban salah" — setiap opsi membawa bobot ke 1 kompetensi.
     *
     * Kolom kunci:
     *   - competency_id : kompetensi yang dipengaruhi jika siswa memilih opsi ini
     *   - weight        : bobot kontribusi ke kompetensi tersebut (default 1.0)
     *
     * Kolom media:
     *   - media_type / media_url : jawaban bisa berupa teks, gambar, atau video
     *
     * Contoh 1 soal tentang password:
     *   option_label='A', option_text='D#9kL!21z', competency_id=LD, weight=1.0
     *   option_label='B', option_text='andi123',   competency_id=LK, weight=1.0
     *   option_label='C', option_text='12345678',  competency_id=CT, weight=1.0
     *   option_label='D', option_text='Andi2007',  competency_id=DPS, weight=1.0
     */
    public function up(): void
    {
        Schema::create('answer_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')
                  ->constrained('questions')
                  ->cascadeOnDelete();
            $table->foreignId('competency_id')
                  ->constrained('competencies')
                  ->restrictOnDelete();  // protect: jangan hapus kompetensi jika masih dipakai
            $table->string('option_label', 5);            // 'A', 'B', 'C', 'D'
            $table->text('option_text')->nullable();       // null jika jawaban berupa gambar saja
            $table->enum('media_type', ['none', 'image', 'video'])->default('none');
            $table->string('media_url')->nullable();
            $table->decimal('weight', 5, 2)->default(1.00); // bobot, bisa 0.50, 1.00, 2.00, dst.
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            // Satu soal tidak boleh punya 2 opsi dengan label sama (misal 2x opsi 'A')
            $table->unique(['question_id', 'option_label']);
            $table->index(['question_id', 'competency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answer_options');
    }
};
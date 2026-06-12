<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel bank soal.
     *
     * Kolom media:
     *   - media_type : 'none' | 'image' | 'video'
     *   - media_url  : path file di storage (null jika media_type = 'none')
     *   - media_duration_seconds : khusus video, validasi <= 300 detik (5 menit)
     *
     * competency_id di sini adalah "kompetensi utama" soal (untuk filter admin).
     * Pengaruh nyata ke skor ada di kolom competency_id pada answer_options.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assestment_id')
                  ->constrained('assestments')
                  ->cascadeOnDelete();
            $table->foreignId('competency_id')
                  ->nullable()
                  ->constrained('competencies')
                  ->nullOnDelete();
            $table->text('question_text')->nullable();    // boleh null jika soal hanya berupa gambar/video
            $table->enum('media_type', ['none', 'image', 'video'])->default('none');
            $table->string('media_url')->nullable();
            $table->unsignedSmallInteger('media_duration_seconds')->nullable();  // validasi <= 300
            $table->unsignedSmallInteger('order_number')->default(0);            // urutan tampil
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['assestment_id', 'order_number']);
            $table->index(['assestment_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
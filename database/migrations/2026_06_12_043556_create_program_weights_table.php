<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel bobot kompetensi per program studi.
     * Admin dapat mengubah bobot ini melalui UI tanpa perlu hardcode di backend.
     *
     * Contoh data:
     *   study_program: SI  | competency: LD  | weight: 0.35
     *   study_program: SI  | competency: LK  | weight: 0.20
     *   study_program: SI  | competency: CT  | weight: 0.20
     *   study_program: SI  | competency: DPS | weight: 0.25
     *
     * Constraint: total weight per study_program harus = 1.0
     * (validasi di aplikasi layer, bukan di DB)
     */
    public function up(): void
    {
        Schema::create('program_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')
                  ->constrained('study_programs')
                  ->cascadeOnDelete();
            $table->foreignId('competency_id')
                  ->constrained('competencies')
                  ->cascadeOnDelete();
            $table->decimal('weight', 5, 4);              // 4 desimal: 0.3500, 0.2000, dst.
            $table->timestamps();

            // Satu program studi hanya boleh punya 1 bobot per kompetensi
            $table->unique(['study_program_id', 'competency_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_weights');
    }
};
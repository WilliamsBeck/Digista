<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyelaraskan skema lama (ejaan "assestment") dengan kode yang sudah
 * di-refactor menjadi "assessment".
 *
 * Idempotent: hanya me-rename bila nama lama masih ada. Aman dijalankan pada
 *  - basis data lama (masih "assestments" / "assestment_id") -> di-rename,
 *  - basis data yang sudah di-rename manual -> dilewati,
 *  - basis data fresh (create migration langsung membuat "assessments") -> dilewati.
 *
 * RENAME pada MySQL 8 mempertahankan foreign key & index, sehingga data
 * (mis. ribuan sekolah) tetap utuh tanpa perlu migrate:fresh.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assestments') && !Schema::hasTable('assessments')) {
            Schema::rename('assestments', 'assessments');
        }

        if (Schema::hasColumn('questions', 'assestment_id')) {
            DB::statement('ALTER TABLE questions RENAME COLUMN assestment_id TO assessment_id');
        }

        if (Schema::hasColumn('student_sessions', 'assestment_id')) {
            DB::statement('ALTER TABLE student_sessions RENAME COLUMN assestment_id TO assessment_id');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assessments') && !Schema::hasTable('assestments')) {
            Schema::rename('assessments', 'assestments');
        }

        if (Schema::hasColumn('questions', 'assessment_id')) {
            DB::statement('ALTER TABLE questions RENAME COLUMN assessment_id TO assestment_id');
        }

        if (Schema::hasColumn('student_sessions', 'assessment_id')) {
            DB::statement('ALTER TABLE student_sessions RENAME COLUMN assessment_id TO assestment_id');
        }
    }
};

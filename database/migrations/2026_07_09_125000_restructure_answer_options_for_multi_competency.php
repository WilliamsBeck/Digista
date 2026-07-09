<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create answer_option_competencies pivot table
        Schema::create('answer_option_competencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_option_id')->constrained('answer_options')->cascadeOnDelete();
            $table->foreignId('competency_id')->constrained('competencies')->restrictOnDelete();
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->timestamps();
            
            $table->unique(['answer_option_id', 'competency_id'], 'aoc_unique');
        });

        // 2. Create student_answer_competencies pivot table
        Schema::create('student_answer_competencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_answer_id')->constrained('student_answers')->cascadeOnDelete();
            $table->foreignId('competency_id_snapshot')->constrained('competencies')->restrictOnDelete();
            $table->decimal('weight_snapshot', 5, 2);
            $table->timestamps();
            
            $table->unique(['student_answer_id', 'competency_id_snapshot'], 'sac_unique');
        });

        // 3. Migrate data from old columns to new pivot tables
        $options = DB::table('answer_options')->get();
        foreach ($options as $opt) {
            if (property_exists($opt, 'competency_id') && $opt->competency_id) {
                DB::table('answer_option_competencies')->insert([
                    'answer_option_id' => $opt->id,
                    'competency_id' => $opt->competency_id,
                    'weight' => $opt->weight,
                    'created_at' => $opt->created_at ?? now(),
                    'updated_at' => $opt->updated_at ?? now(),
                ]);
            }
        }

        $answers = DB::table('student_answers')->get();
        foreach ($answers as $ans) {
            if (property_exists($ans, 'competency_id_snapshot') && $ans->competency_id_snapshot) {
                DB::table('student_answer_competencies')->insert([
                    'student_answer_id' => $ans->id,
                    'competency_id_snapshot' => $ans->competency_id_snapshot,
                    'weight_snapshot' => $ans->weight_snapshot,
                    'created_at' => $ans->created_at ?? now(),
                    'updated_at' => $ans->updated_at ?? now(),
                ]);
            }
        }

        // 4. Drop old columns from answer_options
        Schema::table('answer_options', function (Blueprint $table) {
            // Drop foreign key and index
            $table->dropForeign(['competency_id']);
            $table->dropIndex(['question_id', 'competency_id']);
            
            $table->dropColumn('competency_id');
            $table->dropColumn('weight');
        });

        // 5. Drop old columns from student_answers
        Schema::table('student_answers', function (Blueprint $table) {
            // Only drop index, no foreign key was defined in original migration
            $table->dropIndex(['session_id', 'competency_id_snapshot']);
            
            $table->dropColumn('competency_id_snapshot');
            $table->dropColumn('weight_snapshot');
        });
    }

    public function down(): void
    {
        // 1. Re-add old columns to student_answers
        Schema::table('student_answers', function (Blueprint $table) {
            $table->unsignedBigInteger('competency_id_snapshot')->nullable();
            $table->decimal('weight_snapshot', 5, 2)->nullable();
            $table->index(['session_id', 'competency_id_snapshot']);
        });

        // 2. Re-add old columns to answer_options
        Schema::table('answer_options', function (Blueprint $table) {
            $table->unsignedBigInteger('competency_id')->nullable();
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->index(['question_id', 'competency_id']);
        });

        // 3. Migrate back data (lossy, only takes first competency)
        $options = DB::table('answer_option_competencies')->groupBy('answer_option_id')->get();
        foreach ($options as $opt) {
            DB::table('answer_options')->where('id', $opt->answer_option_id)->update([
                'competency_id' => $opt->competency_id,
                'weight' => $opt->weight,
            ]);
        }

        $answers = DB::table('student_answer_competencies')->groupBy('student_answer_id')->get();
        foreach ($answers as $ans) {
            DB::table('student_answers')->where('id', $ans->student_answer_id)->update([
                'competency_id_snapshot' => $ans->competency_id_snapshot,
                'weight_snapshot' => $ans->weight_snapshot,
            ]);
        }

        // Re-add foreign key constraint
        Schema::table('answer_options', function (Blueprint $table) {
            $table->foreign('competency_id')->references('id')->on('competencies')->restrictOnDelete();
        });

        // 4. Drop pivot tables
        Schema::dropIfExists('student_answer_competencies');
        Schema::dropIfExists('answer_option_competencies');
    }
};

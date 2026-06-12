<?php

namespace App\Imports;

use App\Models\AnswerOption;
use App\Models\Competency;
use App\Models\Question;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    protected $assestmentId;
    protected $competencies;

    public function __construct($assestmentId)
    {
        $this->assestmentId = $assestmentId;
        // Cache competencies by code (uppercase)
        $this->competencies = Competency::all()->keyBy(function ($item) {
            return strtoupper($item->code);
        });
    }

    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                // Ignore rows without question text
                if (empty($row['teks_pertanyaan']) && empty($row['url_media_soal'])) {
                    continue;
                }

                // Create Question
                $question = Question::create([
                    'assestment_id'          => $this->assestmentId,
                    'question_text'          => $row['teks_pertanyaan'] ?? null,
                    'media_type'             => in_array(strtolower($row['tipe_media_soal_noneimagevideo'] ?? ''), ['none', 'image', 'video']) ? strtolower($row['tipe_media_soal_noneimagevideo']) : 'none',
                    'media_url'              => $row['url_media_soal'] ?? null,
                    'media_duration_seconds' => !empty($row['durasi_media_soal_detik']) ? (int) $row['durasi_media_soal_detik'] : null,
                    'order_number'           => !empty($row['urutan_soal']) ? (int) $row['urutan_soal'] : 0,
                ]);

                // Create Answer Options
                $labels = ['A', 'B', 'C', 'D'];
                foreach ($labels as $label) {
                    $l = strtolower($label);
                    $competencyCode = strtoupper($row["kode_kompetensi_{$l}"] ?? '');
                    $competencyId = isset($this->competencies[$competencyCode]) ? $this->competencies[$competencyCode]->id : null;

                    // If a competency code is missing, we still create the option or maybe we skip?
                    // Better to require it, or default to null if not strict, but AnswerOption requires competency_id.
                    if (empty($row["teks_pilihan_{$l}"]) && empty($row["url_media_pilihan_{$l}"])) {
                        continue; // Skip empty options
                    }

                    if (!$competencyId) {
                        // Fallback or skip if competency is strictly required, let's just proceed and let DB throw error or we pick a default.
                        // Actually, competency_id is required in AnswerOption table, so we must provide it.
                        // If it fails, the transaction will rollback.
                    }

                    $mediaTypeKey = "tipe_media_pilihan_{$l}_noneimagevideo";
                    // in the header we had 'Tipe Media Pilihan A (none/image/video)', Maatwebsite converts it to 'tipe_media_pilihan_a_noneimagevideo'

                    AnswerOption::create([
                        'question_id'            => $question->id,
                        'competency_id'          => $competencyId,
                        'option_label'           => $label,
                        'option_text'            => $row["teks_pilihan_{$l}"] ?? null,
                        'weight'                 => isset($row["bobot_{$l}_0_1"]) ? (float) $row["bobot_{$l}_0_1"] : 0,
                        'media_type'             => in_array(strtolower($row[$mediaTypeKey] ?? ''), ['none', 'image', 'video']) ? strtolower($row[$mediaTypeKey]) : 'none',
                        'media_url'              => $row["url_media_pilihan_{$l}"] ?? null,
                        'media_duration_seconds' => null, // Not tracking duration for option media yet in Excel to save space
                    ]);
                }
            }
        });
    }
}

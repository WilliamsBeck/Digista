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
    protected $assessmentId;
    protected $competencies;

    public function __construct($assessmentId)
    {
        $this->assessmentId = $assessmentId;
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
                    'assessment_id'          => $this->assessmentId,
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
                    
                    if (empty($row["teks_pilihan_{$l}"]) && empty($row["url_media_pilihan_{$l}"])) {
                        continue;
                    }

                    $mediaTypeKey = "tipe_media_pilihan_{$l}";

                    $answerOption = AnswerOption::create([
                        'question_id'            => $question->id,
                        'option_label'           => $label,
                        'option_text'            => $row["teks_pilihan_{$l}"] ?? null,
                        'media_type'             => in_array(strtolower($row[$mediaTypeKey] ?? ''), ['none', 'image', 'video']) ? strtolower($row[$mediaTypeKey]) : 'none',
                        'media_url'              => $row["url_media_pilihan_{$l}"] ?? null,
                        'media_duration_seconds' => null,
                    ]);

                    // Parse Kompetensi Bobot string (e.g. "LD:4, CT:1")
                    $compStr = $row["kompetensi_bobot_{$l}"] ?? '';
                    $syncData = [];
                    if (!empty(trim($compStr))) {
                        $parts = explode(',', $compStr);
                        foreach ($parts as $part) {
                            $pair = explode(':', $part);
                            if (count($pair) == 2) {
                                $code = strtoupper(trim($pair[0]));
                                $weight = (float) trim($pair[1]);
                                if (isset($this->competencies[$code])) {
                                    $syncData[$this->competencies[$code]->id] = ['weight' => $weight];
                                }
                            }
                        }
                    }
                    if (!empty($syncData)) {
                        $answerOption->competencies()->sync($syncData);
                    }
                }
            }
        });
    }
}

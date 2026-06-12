<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnswerOption extends Model
{
    protected $fillable = [
        'question_id',
        'competency_id',   // Kompetensi yang diboost oleh pilihan ini (LD/LK/CT/DPS)
        'option_label',    // A, B, C, atau D
        'option_text',
        'media_type',      // none, image, video
        'media_url',
        'media_duration_seconds',
        'weight',          // Bobot kontribusi ke kompetensi (float, e.g. 0.8, 1.0)
    ];

    protected $casts = [
        'weight'                 => 'float',
        'media_duration_seconds' => 'integer',
        'created_at'             => 'datetime',
    ];

    // Setiap pilihan jawaban memetakan ke tepat satu kompetensi dengan bobot tertentu
    public const LABELS = ['A', 'B', 'C', 'D'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    // Kompetensi yang "diboost" jika pilihan ini dipilih siswa
    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }

    public function studentAnswers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class);
    }
}
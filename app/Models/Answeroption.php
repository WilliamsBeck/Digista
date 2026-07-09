<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnswerOption extends Model
{
    protected $fillable = [
        'question_id',
        'option_label',    // A, B, C, atau D
        'option_text',
        'media_type',      // none, image, video
        'media_url',
        'media_duration_seconds',
    ];

    protected $casts = [
        'media_duration_seconds' => 'integer',
        'created_at'             => 'datetime',
    ];

    // Setiap pilihan jawaban memetakan ke tepat satu kompetensi dengan bobot tertentu
    public const LABELS = ['A', 'B', 'C', 'D'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    // Kompetensi-kompetensi yang "diboost" jika pilihan ini dipilih siswa
    public function competencies()
    {
        return $this->belongsToMany(Competency::class, 'answer_option_competencies')
                    ->withPivot('weight')
                    ->withTimestamps();
    }

    public function studentAnswers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class);
    }
}
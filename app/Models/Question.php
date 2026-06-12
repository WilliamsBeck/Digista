<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'assestment_id',
        'competency_id',
        'question_text',
        'media_type',
        'media_url',
        'media_duration_seconds',
        'order_number',
    ];

    protected $casts = [
        'created_at'             => 'datetime',
        'order_number'           => 'integer',
        'media_duration_seconds' => 'integer',
    ];

    // Tipe media yang didukung sesuai scoring flow (teks, gambar, video ≤5 menit)
    public const MEDIA_TYPES = ['none', 'image', 'video'];

    public function assestment(): BelongsTo
    {
        return $this->belongsTo(Assestment::class);
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }

    // Pilihan jawaban diurutkan A-D sesuai option_label
    public function answerOptions(): HasMany
    {
        return $this->hasMany(AnswerOption::class)->orderBy('option_label');
    }

    public function studentAnswers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class);
    }

    // Validasi: setiap soal harus punya tepat 4 pilihan (A/B/C/D)
    public function getIsCompleteAttribute(): bool
    {
        return $this->answerOptions()->count() === 4;
    }
}
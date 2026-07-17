<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assestment extends Model
{
    public $timestamps = false;

    protected $table = 'assestments';

    protected $fillable = [
        'title',
        'duration_minutes',
        'max_attempts',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'starts_at'   => 'datetime',
        'ends_at'     => 'datetime',
        'created_at'  => 'datetime',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order_number');
    }

    public function studentSessions(): HasMany
    {
        return $this->hasMany(StudentSession::class);
    }

    // Jumlah soal yang sudah ditambahkan ke assestment ini
    public function getQuestionCountAttribute(): int
    {
        return $this->questions()->count();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentSession extends Model
{
    protected $table = 'student_sessions';

    protected $fillable = [
        'assestment_id',
        'user_id',
        'status',
        'started_at',
        'submitted_at',
        'score_ld',
        'score_lk',
        'score_ct',
        'score_dps',
        'interest_score',
        'final_score',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'score_ld' => 'float',
        'score_lk' => 'float',
        'score_ct' => 'float',
        'score_dps' => 'float',
        'interest_score' => 'float',
        'final_score' => 'float',
    ];

    public function assestment(): BelongsTo
    {
        return $this->belongsTo(Assestment::class, 'assestment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studentAnswers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class, 'session_id');
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(SessionRecommendation::class, 'session_id');
    }

    public function topRecommendation()
    {
        return $this->hasOne(SessionRecommendation::class, 'session_id')->where('rank', 1);
    }
}

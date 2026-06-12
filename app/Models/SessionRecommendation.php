<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionRecommendation extends Model
{
    protected $table = 'session_recommendations';

    protected $fillable = [
        'session_id',
        'study_program_id',
        'competency_score',
        'interest_score',
        'final_score',
        'rank',
        'label',
    ];

    protected $casts = [
        'competency_score' => 'float',
        'interest_score' => 'float',
        'final_score' => 'float',
        'rank' => 'integer',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(StudentSession::class, 'session_id');
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }
}

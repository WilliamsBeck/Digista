<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAnswer extends Model
{
    protected $table = 'student_answers';

    protected $fillable = [
        'session_id',
        'question_id',
        'answer_option_id',
        'competency_id_snapshot',
        'weight_snapshot',
        'answered_at',
    ];

    protected $casts = [
        'weight_snapshot' => 'float',
        'answered_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(StudentSession::class, 'session_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function answerOption(): BelongsTo
    {
        return $this->belongsTo(AnswerOption::class);
    }

    public function competencySnapshot(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competency_id_snapshot');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramWeight extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'study_program_id',
        'competency_id',
        'weight',
    ];

    protected $casts = [
        'weight' => 'float',
    ];

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }
}
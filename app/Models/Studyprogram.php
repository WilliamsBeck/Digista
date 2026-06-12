<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    protected $table = 'study_programs';

    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function programWeights(): HasMany
    {
        return $this->hasMany(ProgramWeight::class, 'study_program_id');
    }

    public function recommendations(): HasMany
    {
        return $this->hasMany(SessionRecommendation::class, 'study_program_id');
    }
}
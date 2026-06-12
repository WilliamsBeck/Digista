<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competency extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
    ];

    // Kode kompetensi yang valid sesuai sistem: LD, LK, CT, DPS
    public const CODES = ['LD', 'LK', 'CT', 'DPS'];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function answerOptions(): HasMany
    {
        return $this->hasMany(AnswerOption::class);
    }

    public function programWeights(): HasMany
    {
        return $this->hasMany(ProgramWeight::class);
    }
}
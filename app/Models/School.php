<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class School extends Model
{
    use HasFactory;

    protected $fillable = ['district_id', 'name', 'address'];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function regency()
    {
        return $this->hasOneThrough(Regency::class, District::class, 'id', 'id', 'district_id', 'regency_id');
    }
}

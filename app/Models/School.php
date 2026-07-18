<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class School extends Model
{
    use HasFactory;

    protected $fillable = ['district_id', 'name', 'address', 'extra_attempts', 'extra_attempts_until'];

    protected $casts = [
        'extra_attempts_until' => 'datetime',
    ];

    /**
     * Bonus percobaan yang sedang berlaku.
     * Bonus dengan masa berlaku terlewati otomatis dihitung 0 —
     * tidak perlu direset manual setelah event kunjungan selesai.
     */
    public function activeExtraAttempts(): int
    {
        if ($this->extra_attempts <= 0) return 0;
        if ($this->extra_attempts_until && $this->extra_attempts_until->isPast()) return 0;
        return (int) $this->extra_attempts;
    }

    public function attemptBonuses()
    {
        return $this->hasMany(SchoolAttemptBonus::class)->latest();
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function regency()
    {
        return $this->hasOneThrough(Regency::class, District::class, 'id', 'id', 'district_id', 'regency_id');
    }
}

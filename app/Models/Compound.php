<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compound extends Model
{
    protected $fillable = [
        'parking_session_id',
        'compound_rate_id',
        'initial_fee',
        'additional_fee',
        'total_amount',
        'reason',
        'status',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'initial_fee' => 'decimal:2',
            'additional_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function parkingSession(): BelongsTo
    {
        return $this->belongsTo(ParkingSession::class);
    }

    public function compoundRate(): BelongsTo
    {
        return $this->belongsTo(CompoundRate::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}

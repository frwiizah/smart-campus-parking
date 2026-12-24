<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingLot extends Model
{
    protected $fillable = [
        'parking_zone_id',
        'lot_number',
        'status',
        'is_reserved',
        'reserved_for_role',
    ];

    protected function casts(): array
    {
        return [
            'is_reserved' => 'boolean',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ParkingZone::class, 'parking_zone_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ParkingSession::class);
    }
}

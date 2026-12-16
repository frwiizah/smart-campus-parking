<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZoneRule extends Model
{
    protected $fillable = [
        'parking_zone_id',
        'allowed_role',
        'max_duration_minutes',
        'grace_period_minutes',
        'max_extension_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'max_duration_minutes' => 'integer',
            'grace_period_minutes' => 'integer',
            'max_extension_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ParkingZone::class, 'parking_zone_id');
    }
}

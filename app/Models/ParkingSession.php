<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingSession extends Model
{
    protected $fillable = [
        'user_id',
        'parking_lot_id',
        'guest_name',
        'guest_phone',
        'guest_ic_last4',
        'guest_token',
        'check_in_at',
        'expires_at',
        'check_out_at',
        'status',
        'total_extension_minutes',
    ];

    protected function casts(): array
    {
        return [
            'check_in_at' => 'datetime',
            'expires_at' => 'datetime',
            'check_out_at' => 'datetime',
            'total_extension_minutes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guestProfile(): BelongsTo
    {
        return $this->belongsTo(
            GuestProfile::class,
            'guest_token',
            'guest_token'
        );
    }

    public function parkingLot(): BelongsTo
    {
        return $this->belongsTo(ParkingLot::class);
    }

    public function extensions(): HasMany
    {
        return $this->hasMany(ParkingExtension::class);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['ACTIVE', 'EXPIRED'], true)
            && $this->check_out_at === null;
    }
}

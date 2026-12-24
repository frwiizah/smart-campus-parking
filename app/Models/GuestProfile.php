<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuestProfile extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'ic_last4',
        'guest_token',
    ];

    public function parkingSessions(): HasMany
    {
        return $this->hasMany(
            ParkingSession::class,
            'guest_token',
            'guest_token'
        );
    }
}

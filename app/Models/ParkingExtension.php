<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParkingExtension extends Model
{
    protected $fillable = [
        'parking_session_id',
        'requested_minutes',
        'approved_minutes',
        'status',
        'requested_at',
        'reviewed_at',
        'reviewed_by',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'requested_minutes' => 'integer',
            'approved_minutes' => 'integer',
        ];
    }

    public function parkingSession(): BelongsTo
    {
        return $this->belongsTo(ParkingSession::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}

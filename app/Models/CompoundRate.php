<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompoundRate extends Model
{
    protected $fillable = [
        'name',
        'initial_fee',
        'additional_hourly_fee',
        'grace_period_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'initial_fee' => 'decimal:2',
            'additional_hourly_fee' => 'decimal:2',
            'grace_period_minutes' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function compounds(): HasMany
    {
        return $this->hasMany(Compound::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Vehicle extends Model
{
    const FUEL_TYPE_DIESEL = 'diesel';
    protected $fillable = [
        'client_id', 'make', 'model', 'year', 'chassis_number',
        'engine_displacement_cc', 'fuel_type', 'estimated_value', 'purchase_date', 'public_id'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'estimated_value' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->public_id = (string) Str::uuid();
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function policies(): HasMany
    {
        return $this->hasMany(Policy::class);
    }
}

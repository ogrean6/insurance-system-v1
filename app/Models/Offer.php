<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Offer extends Model
{
    const STATUS_ACTIVE = 'active';
    const STATUS_SELECTED = 'selected';
    protected $fillable = [
        'quote_id', 'offer_code', 'package_name', 'premium_amount', 'premium_currency',
        'deductible_amount', 'deductible_currency', 'coverage', 'duration_months', 'status',
    ];

    protected $casts = [
        'coverage' => 'array',
        'premium_amount' => 'decimal:2',
        'deductible_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->public_id = (string) Str::uuid();
        });
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }

    public function policy(): HasOne
    {
        return $this->hasOne(Policy::class);
    }
}

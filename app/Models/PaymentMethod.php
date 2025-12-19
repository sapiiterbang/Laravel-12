<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PaymentMethod extends Model
{
    protected $table = 'payment_methods';

    protected $fillable = [
        'name',
        'type',
        'account_name',
        'account_number',
        'logo',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope for active payment methods only
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for bank type only
     */
    public function scopeBank(Builder $query): Builder
    {
        return $query->where('type', 'bank');
    }

    /**
     * Scope for e-wallet type only
     */
    public function scopeEwallet(Builder $query): Builder
    {
        return $query->where('type', 'ewallet');
    }

    /**
     * Get display name with account info
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->name} - {$this->account_number} ({$this->account_name})";
    }
}

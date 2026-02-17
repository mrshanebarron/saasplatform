<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $guarded = [];
    protected $casts = ['features' => 'array', 'monthly_price' => 'decimal:2', 'yearly_price' => 'decimal:2', 'is_popular' => 'boolean', 'is_active' => 'boolean'];

    public function subscriptions() { return $this->hasMany(Subscription::class); }
    public function getYearlySavingsAttribute(): int { return $this->monthly_price > 0 ? round((1 - ($this->yearly_price / ($this->monthly_price * 12))) * 100) : 0; }
}

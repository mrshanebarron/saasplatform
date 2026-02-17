<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $guarded = [];
    protected $casts = ['amount' => 'decimal:2', 'current_period_start' => 'date', 'current_period_end' => 'date', 'trial_ends_at' => 'date', 'cancelled_at' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(Plan::class); }
    public function isActive(): bool { return $this->status === 'active' && $this->current_period_end >= now(); }
}

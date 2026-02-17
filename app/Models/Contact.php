<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $guarded = [];
    protected $casts = ['lifetime_value' => 'decimal:2', 'last_contact_at' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function getFullNameAttribute(): string { return $this->first_name . ' ' . $this->last_name; }
}

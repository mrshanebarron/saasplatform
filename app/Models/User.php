<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'company', 'phone', 'avatar', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function subscription() { return $this->hasOne(Subscription::class)->where('status', 'active'); }
    public function subscriptions() { return $this->hasMany(Subscription::class); }
    public function contacts() { return $this->hasMany(Contact::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'name',
        'last_login_at',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    /**
     * Get the ports for the user.
     */
    public function ports()
    {
        return $this->hasMany(Port::class);
    }

    /**
     * Get the vessel classes for the user.
     */
    public function vesselClasses()
    {
        return $this->hasMany(VesselClass::class);
    }

    /**
     * Get the water bodies for the user.
     */
    public function waterBodies()
    {
        return $this->hasMany(WaterBody::class);
    }

    /**
     * Get the freight rates for the user.
     */
    public function freightRates()
    {
        return $this->hasMany(FreightRate::class);
    }

    /**
     * Get the market data for the user.
     */
    public function marketData()
    {
        return $this->hasMany(MarketData::class);
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->username === 'admin' || $this->email === 'admin@shipbroker.com';
    }

    /**
     * Update last login timestamp.
     */
    public function updateLastLogin(): void
    {
        $this->update(['last_login_at' => now()]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'country',
        'region',
        'latitude',
        'longitude',
        'type',
        'major_port',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'major_port' => 'boolean',
    ];

    /**
     * Get the user that owns the port.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get freight rates where this port is POL.
     */
    public function freightRatesAsPol()
    {
        return $this->hasMany(FreightRate::class, 'pol', 'name');
    }

    /**
     * Get freight rates where this port is POD.
     */
    public function freightRatesAsPod()
    {
        return $this->hasMany(FreightRate::class, 'pod', 'name');
    }

    /**
     * Scope for major ports only.
     */
    public function scopeMajor($query)
    {
        return $query->where('major_port', true);
    }

    /**
     * Scope for ports in a specific region.
     */
    public function scopeInRegion($query, string $region)
    {
        return $query->where('region', $region);
    }

    /**
     * Get formatted coordinates.
     */
    public function getFormattedCoordinatesAttribute(): string
    {
        return "{$this->latitude}°, {$this->longitude}°";
    }
}

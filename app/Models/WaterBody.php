<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterBody extends Model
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
        'type',
        'latitude',
        'longitude',
        'coordinates',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'coordinates' => 'array',
    ];

    /**
     * Get the user that owns the water body.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for specific type.
     */
    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for gulfs.
     */
    public function scopeGulfs($query)
    {
        return $query->where('type', 'Gulf');
    }

    /**
     * Scope for seas.
     */
    public function scopeSeas($query)
    {
        return $query->where('type', 'Sea');
    }

    /**
     * Scope for oceans.
     */
    public function scopeOceans($query)
    {
        return $query->where('type', 'Ocean');
    }

    /**
     * Scope for canals.
     */
    public function scopeCanals($query)
    {
        return $query->where('type', 'Canal');
    }

    /**
     * Get formatted coordinates.
     */
    public function getFormattedCoordinatesAttribute(): string
    {
        return "{$this->latitude}°, {$this->longitude}°";
    }
}

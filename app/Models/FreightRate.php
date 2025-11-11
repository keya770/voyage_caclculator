<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreightRate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'pol',
        'pod',
        'vessel_class',
        'vessel_name',
        'rate',
        'currency',
        'cargo_type',
        'cargo_quantity',
        'stowage_factor',
        'ship_owner',
        'charterer',
        'laycan',
        'remarks',
        'distance',
        'transit_time',
        'water_bodies',
        'market_condition',
        'date_recorded',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'rate' => 'decimal:2',
        'cargo_quantity' => 'decimal:2',
        'stowage_factor' => 'decimal:2',
        'distance' => 'decimal:2',
        'transit_time' => 'integer',
        'water_bodies' => 'array',
        'date_recorded' => 'date',
    ];

    /**
     * Get the user that owns the freight rate.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the POL port.
     */
    public function polPort()
    {
        return $this->belongsTo(Port::class, 'pol', 'name');
    }

    /**
     * Get the POD port.
     */
    public function podPort()
    {
        return $this->belongsTo(Port::class, 'pod', 'name');
    }

    /**
     * Get the vessel class.
     */
    public function vesselClass()
    {
        return $this->belongsTo(VesselClass::class, 'vessel_class', 'name');
    }

    /**
     * Scope for specific market condition.
     */
    public function scopeMarketCondition($query, string $condition)
    {
        return $query->where('market_condition', $condition);
    }

    /**
     * Scope for high market.
     */
    public function scopeHighMarket($query)
    {
        return $query->where('market_condition', 'High');
    }

    /**
     * Scope for low market.
     */
    public function scopeLowMarket($query)
    {
        return $query->where('market_condition', 'Low');
    }

    /**
     * Scope for stable market.
     */
    public function scopeStableMarket($query)
    {
        return $query->where('market_condition', 'Stable');
    }

    /**
     * Scope for specific route.
     */
    public function scopeRoute($query, string $pol, string $pod)
    {
        return $query->where('pol', $pol)->where('pod', $pod);
    }

    /**
     * Scope for recent rates.
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('date_recorded', '>=', now()->subDays($days));
    }

    /**
     * Get formatted rate.
     */
    public function getFormattedRateAttribute(): string
    {
        return number_format($this->rate, 2) . ' ' . $this->currency;
    }

    /**
     * Get route string.
     */
    public function getRouteAttribute(): string
    {
        return "{$this->pol} → {$this->pod}";
    }

    /**
     * Get formatted transit time.
     */
    public function getFormattedTransitTimeAttribute(): string
    {
        if (!$this->transit_time) {
            return '-';
        }

        $days = floor($this->transit_time / 24);
        $hours = $this->transit_time % 24;

        if ($days === 0) {
            return "{$hours}h";
        }

        return "{$days}d {$hours}h";
    }
}

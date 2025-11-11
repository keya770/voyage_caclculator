<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketData extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'date',
        'segment',
        'vessel_size',
        'route',
        'rate',
        'change_percent',
        'condition',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'rate' => 'decimal:2',
        'change_percent' => 'decimal:2',
    ];

    /**
     * Get the user that owns the market data.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for specific segment.
     */
    public function scopeSegment($query, string $segment)
    {
        return $query->where('segment', $segment);
    }

    /**
     * Scope for specific condition.
     */
    public function scopeCondition($query, string $condition)
    {
        return $query->where('condition', $condition);
    }

    /**
     * Scope for recent data.
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('date', '>=', now()->subDays($days));
    }

    /**
     * Scope for high market.
     */
    public function scopeHighMarket($query)
    {
        return $query->where('condition', 'High');
    }

    /**
     * Scope for low market.
     */
    public function scopeLowMarket($query)
    {
        return $query->where('condition', 'Low');
    }

    /**
     * Scope for stable market.
     */
    public function scopeStableMarket($query)
    {
        return $query->where('condition', 'Stable');
    }

    /**
     * Get formatted rate.
     */
    public function getFormattedRateAttribute(): string
    {
        return '$' . number_format($this->rate, 2);
    }

    /**
     * Get formatted change.
     */
    public function getFormattedChangeAttribute(): string
    {
        $sign = $this->change_percent >= 0 ? '+' : '';
        return $sign . number_format($this->change_percent, 1) . '%';
    }

    /**
     * Get trend indicator.
     */
    public function getTrendAttribute(): string
    {
        if ($this->change_percent > 2) return 'up';
        if ($this->change_percent < -2) return 'down';
        return 'stable';
    }
}

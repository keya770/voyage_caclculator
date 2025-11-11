<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselClass extends Model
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
        'category',
        'size_range',
        'description',
        'default_speed_kn',
        'dwt',
        'teu',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'default_speed_kn' => 'decimal:2',
        'dwt' => 'integer',
        'teu' => 'integer',
    ];

    /**
     * Get the user that owns the vessel class.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get freight rates for this vessel class.
     */
    public function freightRates()
    {
        return $this->hasMany(FreightRate::class, 'vessel_class', 'name');
    }

    /**
     * Scope for specific category.
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for dry bulk vessels.
     */
    public function scopeDryBulk($query)
    {
        return $query->where('category', 'Dry Bulk');
    }

    /**
     * Scope for tanker vessels.
     */
    public function scopeTankers($query)
    {
        return $query->where('category', 'Tankers');
    }

    /**
     * Scope for container vessels.
     */
    public function scopeContainers($query)
    {
        return $query->where('category', 'Containers');
    }

    /**
     * Get formatted capacity.
     */
    public function getFormattedCapacityAttribute(): string
    {
        $capacity = [];
        if ($this->dwt) {
            $capacity[] = number_format($this->dwt) . ' DWT';
        }
        if ($this->teu) {
            $capacity[] = number_format($this->teu) . ' TEU';
        }
        return implode(' • ', $capacity);
    }
}

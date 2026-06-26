<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WasteStatistic extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'zone_id',
        'date',
        'total_volume_tons',
        'organic_tons',
        'inorganic_tons',
        'b3_tons',
        'recycled_tons',
        'landfill_tons',
        'operational_cost',
        'efficiency_percentage',
        'pickup_timeliness_pct',
        'fuel_savings_pct',
        'citizen_satisfaction',
        'target_status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'total_volume_tons' => 'decimal:2',
            'organic_tons' => 'decimal:2',
            'inorganic_tons' => 'decimal:2',
            'b3_tons' => 'decimal:2',
            'recycled_tons' => 'decimal:2',
            'landfill_tons' => 'decimal:2',
            'operational_cost' => 'decimal:2',
            'efficiency_percentage' => 'decimal:2',
            'pickup_timeliness_pct' => 'decimal:2',
            'fuel_savings_pct' => 'decimal:2',
            'citizen_satisfaction' => 'decimal:2',
        ];
    }

    /**
     * Get the zone this statistic belongs to.
     */
    public function zone(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
}

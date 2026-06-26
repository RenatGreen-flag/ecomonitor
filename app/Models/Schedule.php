<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'route_id',
        'truck_id',
        'driver_id',
        'scheduled_date',
        'start_time',
        'end_time',
        'status',
        'current_load_tons',
        'target_load_tons',
        'progress_percentage',
        'notes',
        'completed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
            'completed_at' => 'datetime',
            'current_load_tons' => 'decimal:2',
            'target_load_tons' => 'decimal:2',
            'progress_percentage' => 'decimal:2',
        ];
    }

    /**
     * Get the route for this schedule.
     */
    public function route(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Get the truck for this schedule.
     */
    public function truck(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Truck::class);
    }

    /**
     * Get the driver for this schedule.
     */
    public function driver(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the waste collections for this schedule.
     */
    public function wasteCollections(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WasteCollection::class);
    }
}

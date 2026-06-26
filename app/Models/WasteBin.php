<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class WasteBin extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'bin_code',
        'zone_id',
        'address',
        'latitude',
        'longitude',
        'capacity_liters',
        'current_fill_level',
        'sensor_status',
        'last_emptied_at',
        'last_sensor_read_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_emptied_at' => 'datetime',
            'last_sensor_read_at' => 'datetime',
            'current_fill_level' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    /**
     * Get the status color based on fill level.
     */
    public function getStatusColorAttribute(): string
    {
        $fillLevel = (float) $this->current_fill_level;

        if ($fillLevel < 50) {
            return 'primary';
        }

        if ($fillLevel <= 80) {
            return 'tertiary';
        }

        return 'error';
    }

    /**
     * Get the zone this waste bin belongs to.
     */
    public function zone(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Get the sensor readings for this waste bin.
     */
    public function sensorReadings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SensorReading::class);
    }

    /**
     * Get the waste collections for this waste bin.
     */
    public function wasteCollections(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WasteCollection::class);
    }
}

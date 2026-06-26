<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'latitude',
        'longitude',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'string',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    /**
     * Get the waste bins in this zone.
     */
    public function wasteBins(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WasteBin::class);
    }

    /**
     * Get the routes in this zone.
     */
    public function routes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Route::class);
    }

    /**
     * Get the waste statistics for this zone.
     */
    public function wasteStatistics(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(WasteStatistic::class);
    }
}

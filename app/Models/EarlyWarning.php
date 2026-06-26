<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EarlyWarning extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'type',
        'sensor_id',
        'location',
        'title',
        'description',
        'timestamp',
        'severity',
        'acknowledged',
    ];

    protected $casts = [
        'acknowledged' => 'boolean',
    ];
}

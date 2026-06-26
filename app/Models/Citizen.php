<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citizen extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'address',
        'contact',
        'status',
        'weekly_footprint',
        'monthly_footprint',
    ];

    protected $casts = [
        'weekly_footprint' => 'array',
        'monthly_footprint' => 'array',
    ];

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class, 'citizen_id');
    }
}

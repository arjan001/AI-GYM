<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanTemplate extends Model
{
    protected $fillable = [
        'name',
        'description',
        'goal',
        'difficulty_level',
        'estimated_duration_min',
        'exercises',
        'is_active'
    ];

    protected $casts = [
        'exercises' => 'array',
        'is_active' => 'boolean'
    ];
}

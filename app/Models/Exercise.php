<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'description',
        'instructions',
        'target_goals',
        'level',
        'equipment_needed',
        'muscle_groups',
        'is_active'
    ];

    protected $casts = [
        'target_goals' => 'array',
        'muscle_groups' => 'array',
        'is_active' => 'boolean'
    ];

    public function media(): HasMany
    {
        return $this->hasMany(ExerciseMedia::class);
    }

    public function sessionSteps(): HasMany
    {
        return $this->hasMany(SessionStep::class);
    }
}

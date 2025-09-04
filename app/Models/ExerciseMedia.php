<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciseMedia extends Model
{
    protected $fillable = [
        'exercise_id',
        'type',
        'url',
        'filename',
        'mime_type',
        'size_bytes',
        'duration_sec'
    ];

    protected $casts = [
        'duration_sec' => 'integer',
        'size_bytes' => 'integer'
    ];

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}

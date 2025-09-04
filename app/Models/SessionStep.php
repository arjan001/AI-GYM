<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SessionStep extends Model
{
    protected $fillable = [
        'session_id',
        'exercise_id',
        'prescribed',
        'order_index',
        'status',
        'current_set',
        'sets_completed',
        'started_at',
        'completed_at'
    ];

    protected $casts = [
        'prescribed' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }
}

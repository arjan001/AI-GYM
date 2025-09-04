<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Session extends Model
{
    use HasFactory;



    protected $fillable = [
        'user_id',
        'date',
        'goal',
        'status',
        'total_minutes',
        'summary',
    ];

    protected $casts = [
        'date' => 'date',
        'summary' => 'array',
    ];

    /**
     * Get the user that owns the session.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the session steps.
     */
    public function steps(): HasMany
    {
        return $this->hasMany(SessionStep::class)->orderBy('order_index');
    }

    /**
     * Get the selfie assets for this session.
     */
    public function selfieAssets(): HasMany
    {
        return $this->hasMany(SelfieAsset::class);
    }
}

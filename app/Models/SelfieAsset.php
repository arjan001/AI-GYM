<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SelfieAsset extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'selfie_url',
        'selfie_type',
        'captured_at',
        'is_verified',
        'verification_score'
    ];

    protected $casts = [
        'captured_at' => 'datetime',
        'is_verified' => 'boolean',
        'verification_score' => 'float'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }
}

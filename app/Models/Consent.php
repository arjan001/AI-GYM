<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consent extends Model
{
    protected $fillable = [
        'user_id',
        'consent_type',
        'consent_given',
        'consent_date',
        'consent_version',
        'consent_text'
    ];

    protected $casts = [
        'consent_given' => 'boolean',
        'consent_date' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

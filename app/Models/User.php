<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'phone',
        'username',
        'name',
        'sex',
        'dob',
        'height_cm',
        'weight_kg',
        'activity_score',
        'goal',
        'locale',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user's consent record.
     */
    public function consent(): HasOne
    {
        return $this->hasOne(Consent::class);
    }

    /**
     * Get the user's sessions.
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    /**
     * Get the user's selfie assets.
     */
    public function selfieAssets(): HasMany
    {
        return $this->hasMany(SelfieAsset::class);
    }

    /**
     * Get the user's conversation state.
     */
    public function conversationState(): HasOne
    {
        return $this->hasOne(ConversationState::class);
    }

    /**
     * Get the user's notifications.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}

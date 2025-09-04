<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'data',
        'read_at',
        'sent_at',
        'delivery_status',
        'channel'
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'sent_at' => 'datetime'
    ];

    // Notification types
    const TYPE_SESSION_REMINDER = 'session_reminder';
    const TYPE_FEEDBACK_REQUEST = 'feedback_request';
    const TYPE_WELCOME = 'welcome';
    const TYPE_ACHIEVEMENT = 'achievement';
    const TYPE_SYSTEM_UPDATE = 'system_update';
    const TYPE_EXERCISE_TIP = 'exercise_tip';
    const TYPE_MOTIVATION = 'motivation';

    // Delivery channels
    const CHANNEL_WHATSAPP = 'whatsapp';
    const CHANNEL_EMAIL = 'email';
    const CHANNEL_IN_APP = 'in_app';

    // Delivery status
    const STATUS_PENDING = 'pending';
    const STATUS_SENT = 'sent';
    const STATUS_FAILED = 'failed';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_READ = 'read';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    public function scopePending($query)
    {
        return $query->where('delivery_status', self::STATUS_PENDING);
    }

    public function scopeSent($query)
    {
        return $query->where('delivery_status', self::STATUS_SENT);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByChannel($query, $channel)
    {
        return $query->where('channel', $channel);
    }

    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }

    public function markAsSent()
    {
        $this->update([
            'delivery_status' => self::STATUS_SENT,
            'sent_at' => now()
        ]);
    }

    public function markAsDelivered()
    {
        $this->update(['delivery_status' => self::STATUS_DELIVERED]);
    }

    public function markAsFailed()
    {
        $this->update(['delivery_status' => self::STATUS_FAILED]);
    }

    public function isRead()
    {
        return !is_null($this->read_at);
    }

    public function isPending()
    {
        return $this->delivery_status === self::STATUS_PENDING;
    }

    public function isSent()
    {
        return in_array($this->delivery_status, [self::STATUS_SENT, self::STATUS_DELIVERED, self::STATUS_READ]);
    }

    public function isFailed()
    {
        return $this->delivery_status === self::STATUS_FAILED;
    }
} 
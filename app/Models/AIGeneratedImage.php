<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIGeneratedImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exercise_description',
        'image_path',
        'prompt_used',
        'generated_at'
    ];

    protected $casts = [
        'generated_at' => 'datetime'
    ];

    /**
     * Get the user who requested this image
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the full URL for the image
     */
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }

    /**
     * Get the file size of the image
     */
    public function getFileSizeAttribute()
    {
        $fullPath = storage_path('app/public/' . $this->image_path);
        
        if (file_exists($fullPath)) {
            return filesize($fullPath);
        }
        
        return 0;
    }

    /**
     * Get human readable file size
     */
    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Scope for recent images
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('generated_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for specific user
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for specific exercise
     */
    public function scopeForExercise($query, $exerciseDescription)
    {
        return $query->where('exercise_description', 'like', '%' . $exerciseDescription . '%');
    }
}
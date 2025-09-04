<?php

namespace App\Services;

use App\Models\ExerciseMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Upload and store exercise media
     */
    public function uploadExerciseMedia(UploadedFile $file, $exerciseId, $type = 'image')
    {
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('exercises/' . $exerciseId, $filename, 'local');
        
        $media = ExerciseMedia::create([
            'exercise_id' => $exerciseId,
            'type' => $type,
            'url' => $path,
            'filename' => $filename,
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'duration_sec' => $type === 'video' ? $this->getVideoDuration($file) : null,
        ]);
        
        return $media;
    }
    
    /**
     * Get video duration (placeholder - would use FFmpeg in production)
     */
    protected function getVideoDuration($file)
    {
        // In production, use FFmpeg to get actual duration
        return 30; // Default 30 seconds
    }
    
    /**
     * Delete media file and record
     */
    public function deleteMedia($mediaId)
    {
        $media = ExerciseMedia::find($mediaId);
        if ($media) {
            Storage::disk('local')->delete($media->url);
            $media->delete();
            return true;
        }
        return false;
    }
    
    /**
     * Get media URL for display
     */
    public function getMediaUrl($media)
    {
        return Storage::disk('local')->url($media->url);
    }
} 
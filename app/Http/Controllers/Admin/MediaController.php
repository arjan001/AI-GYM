<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExerciseMedia;
use App\Models\SelfieAsset;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{
    protected $mediaService;
    
    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }
    
    public function index()
    {
        $media = ExerciseMedia::with('exercise')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $stats = [
            'images' => ExerciseMedia::where('type', 'image')->count(),
            'videos' => ExerciseMedia::where('type', 'video')->count(),
            'selfies' => SelfieAsset::count(),
            'storage_bytes' => (int) ExerciseMedia::sum('size_bytes'),
        ];

        $selfies = SelfieAsset::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20, ['*'], 'selfies_page');

        return view('admin.modules.media', compact('media', 'stats', 'selfies'));
    }
    
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:10240',
            'exercise_id' => 'required|exists:exercises,id',
            'type' => 'required|in:image,video'
        ]);
        
        try {
            $media = $this->mediaService->uploadExerciseMedia(
                $request->file('file'),
                $request->exercise_id,
                $request->type
            );
            
            return response()->json([
                'success' => true,
                'media' => $media,
                'message' => 'Media uploaded successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:10240',
            'exercise_id' => 'required|exists:exercises,id',
            'type' => 'required|in:image,video'
        ]);
        
        try {
            $media = $this->mediaService->uploadExerciseMedia(
                $request->file('file'),
                $request->exercise_id,
                $request->type
            );
            
            return redirect()->route('admin.media.index')
                ->with('success', 'Media uploaded successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['file' => 'Upload failed: ' . $e->getMessage()]);
        }
    }
    
    public function destroy(ExerciseMedia $media)
    {
        $this->mediaService->deleteMedia($media->id);
        
        return redirect()->route('admin.media.index')
            ->with('success', 'Media deleted successfully');
    }

    public function destroySelfie(SelfieAsset $selfie)
    {
        try {
            // Delete the file from storage
            if ($selfie->selfie_url) {
                $this->mediaService->deleteSelfie($selfie->selfie_url);
            }
            
            // Delete the database record
            $selfie->delete();
            
            return redirect()->route('admin.media.index')
                ->with('success', 'Selfie deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.media.index')
                ->with('error', 'Failed to delete selfie: ' . $e->getMessage());
        }
    }

    public function edit(ExerciseMedia $media)
    {
        return view('admin.modules.media.edit', compact('media'));
    }

    public function update(Request $request, ExerciseMedia $media)
    {
        $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'type' => 'required|in:image,video'
        ]);
        
        $media->update([
            'exercise_id' => $request->exercise_id,
            'type' => $request->type
        ]);
        
        return redirect()->route('admin.media.index')
            ->with('success', 'Media updated successfully');
    }
} 
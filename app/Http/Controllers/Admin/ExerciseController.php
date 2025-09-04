<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\ExerciseMedia;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExerciseController extends Controller
{
    protected $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $bodyRegion = $request->get('body_region', '');
        $level = $request->get('level', '');
        $equipment = $request->get('equipment', '');

        $query = Exercise::withCount(['media', 'sessionSteps']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('cues', 'like', "%{$search}%");
            });
        }

        if ($bodyRegion) {
            $query->where('body_region', $bodyRegion);
        }

        if ($level) {
            $query->where('level', $level);
        }

        if ($equipment) {
            $query->where('equipment', $equipment);
        }

        $exercises = $query->latest()->paginate(20);

        $stats = [
            'total_exercises' => Exercise::count(),
            'exercises_with_media' => Exercise::has('media')->count(),
            'popular_exercises' => Exercise::withCount('sessionSteps')
                ->orderBy('session_steps_count', 'desc')
                ->take(5)
                ->get(),
            'body_region_distribution' => Exercise::selectRaw('body_region, COUNT(*) as count')
                ->groupBy('body_region')
                ->get()
        ];

        return view('admin.modules.exercises', compact('exercises', 'stats', 'search', 'bodyRegion', 'level', 'equipment'));
    }

    public function create()
    {
        return view('admin.exercises.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body_region' => 'required|string|max:100',
            'equipment' => 'required|string|max:100',
            'level' => 'required|in:beginner,intermediate,advanced',
            'target_goals' => 'required|array',
            'target_goals.*' => 'string',
            'contraindications' => 'nullable|array',
            'contraindications.*' => 'string',
            'cues' => 'required|string',
            'media_files' => 'nullable|array',
            'media_files.*' => 'file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240'
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['target_goals'] = json_encode($validated['target_goals']);
        $validated['contraindications'] = json_encode($validated['contraindications'] ?? []);

        $exercise = Exercise::create($validated);

        // Handle media uploads
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $type = in_array($file->getClientOriginalExtension(), ['mp4','mov','avi']) ? 'video' : 'image';
                $this->mediaService->uploadExerciseMedia($file, $exercise->id, $type);
            }
        }

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Exercise created successfully!');
    }

    public function show(Exercise $exercise)
    {
        $exercise->load(['media', 'sessionSteps']);
        
        $stats = [
            'total_usage' => $exercise->sessionSteps()->count(),
            'avg_feedback_score' => $exercise->sessionSteps()
                ->join('feedback', 'session_steps.id', '=', 'feedback.session_step_id')
                ->avg('feedback.difficulty_score'),
            'recent_usage' => $exercise->sessionSteps()
                ->with('session.user')
                ->latest()
                ->take(10)
                ->get()
        ];

        return view('admin.exercises.show', compact('exercise', 'stats'));
    }

    public function edit(Exercise $exercise)
    {
        $exercise->load('media');
        return view('admin.exercises.edit', compact('exercise'));
    }

    public function update(Request $request, Exercise $exercise)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body_region' => 'required|string|max:100',
            'equipment' => 'required|string|max:100',
            'level' => 'required|in:beginner,intermediate,advanced',
            'target_goals' => 'required|array',
            'target_goals.*' => 'string',
            'contraindications' => 'nullable|array',
            'contraindications.*' => 'string',
            'cues' => 'required|string',
            'media_files' => 'nullable|array',
            'media_files.*' => 'file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240'
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['target_goals'] = json_encode($validated['target_goals']);
        $validated['contraindications'] = json_encode($validated['contraindications'] ?? []);

        $exercise->update($validated);

        // Handle media uploads
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                $type = in_array($file->getClientOriginalExtension(), ['mp4','mov','avi']) ? 'video' : 'image';
                $this->mediaService->uploadExerciseMedia($file, $exercise->id, $type);
            }
        }

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Exercise updated successfully!');
    }

    public function destroy(Exercise $exercise)
    {
        // Delete associated media files
        foreach ($exercise->media as $media) {
            $this->mediaService->deleteMedia($media->id);
        }

        $exercise->delete();

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Exercise deleted successfully!');
    }

    public function duplicate(Exercise $exercise)
    {
        $newExercise = $exercise->replicate();
        $newExercise->title = $exercise->title . ' (Copy)';
        $newExercise->slug = Str::slug($newExercise->title);
        $newExercise->save();

        // Duplicate media files
        foreach ($exercise->media as $media) {
            $newMedia = $media->replicate();
            $newMedia->exercise_id = $newExercise->id;
            $newMedia->save();
        }

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Exercise duplicated successfully!');
    }

    public function export(Request $request)
    {
        $exercises = Exercise::withCount(['media', 'sessionSteps'])->get();

        $filename = 'exercises_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function() use ($exercises) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'Title', 'Slug', 'Body Region', 'Equipment', 'Level', 
                'Target Goals', 'Contraindications', 'Cues', 'Media Count', 
                'Usage Count', 'Created At'
            ]);

            // CSV data
            foreach ($exercises as $exercise) {
                fputcsv($file, [
                    $exercise->id,
                    $exercise->title,
                    $exercise->slug,
                    $exercise->body_region,
                    $exercise->equipment,
                    $exercise->level,
                    json_encode($exercise->target_goals),
                    json_encode($exercise->contraindications),
                    $exercise->cues,
                    $exercise->media_count,
                    $exercise->session_steps_count,
                    $exercise->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
} 
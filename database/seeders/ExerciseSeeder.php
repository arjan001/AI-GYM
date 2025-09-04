<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            [
                'slug' => 'bodyweight-squat',
                'title' => 'Bodyweight Squat',
                'body_region' => 'legs',
                'equipment' => 'bodyweight',
                'level' => 'beginner',
                'target_goals' => json_encode(['strength','fat_loss']),
                'contraindications' => json_encode(['knee_pain']),
                'cues' => 'Heels down. Chest up. Sit back.'
            ],
            [
                'slug' => 'dumbbell-row',
                'title' => 'Dumbbell Row',
                'body_region' => 'back',
                'equipment' => 'dumbbell',
                'level' => 'beginner',
                'target_goals' => json_encode(['strength']),
                'contraindications' => json_encode([]),
                'cues' => 'Neutral spine. Pull to hip. Pause.'
            ],
            [
                'slug' => 'plank',
                'title' => 'Plank',
                'body_region' => 'core',
                'equipment' => 'bodyweight',
                'level' => 'beginner',
                'target_goals' => json_encode(['mobility','fat_loss']),
                'contraindications' => json_encode(['lumbago']),
                'cues' => 'Ribs down. Squeeze glutes. Breathe.'
            ],
            [
                'slug' => 'push-up',
                'title' => 'Push-up',
                'body_region' => 'chest',
                'equipment' => 'bodyweight',
                'level' => 'beginner',
                'target_goals' => json_encode(['strength']),
                'contraindications' => json_encode(['shoulder_pain']),
                'cues' => 'Full body line. Lower controlled. Push through.'
            ],
            [
                'slug' => 'lunges',
                'title' => 'Walking Lunges',
                'body_region' => 'legs',
                'equipment' => 'bodyweight',
                'level' => 'beginner',
                'target_goals' => json_encode(['strength','mobility']),
                'contraindications' => json_encode(['knee_pain']),
                'cues' => 'Step forward. Lower back knee. Drive up.'
            ],
            [
                'slug' => 'bridge',
                'title' => 'Glute Bridge',
                'body_region' => 'legs',
                'equipment' => 'bodyweight',
                'level' => 'beginner',
                'target_goals' => json_encode(['strength','rehab']),
                'contraindications' => json_encode([]),
                'cues' => 'Feet flat. Squeeze glutes. Hold top.'
            ],
            [
                'slug' => 'mountain-climber',
                'title' => 'Mountain Climber',
                'body_region' => 'core',
                'equipment' => 'bodyweight',
                'level' => 'beginner',
                'target_goals' => json_encode(['fat_loss']),
                'contraindications' => json_encode(['shoulder_pain']),
                'cues' => 'Plank position. Drive knees. Keep steady.'
            ],
            [
                'slug' => 'wall-sit',
                'title' => 'Wall Sit',
                'body_region' => 'legs',
                'equipment' => 'bodyweight',
                'level' => 'beginner',
                'target_goals' => json_encode(['strength']),
                'contraindications' => json_encode(['knee_pain']),
                'cues' => 'Back flat. Thighs parallel. Hold.'
            ],
        ];

        foreach ($exercises as $exercise) {
            $exercise['created_at'] = now();
            $exercise['updated_at'] = now();
            
            $exerciseId = DB::table('exercises')->insertGetId($exercise);
            
            // Add sample media (placeholder URLs) - insert separately to handle different fields
            DB::table('exercise_media')->insert([
                'exercise_id' => $exerciseId,
                'type' => 'image',
                'url' => 'https://example.com/exercises/' . $exercise['slug'] . '/image.jpg',
                'thumb_url' => 'https://example.com/exercises/' . $exercise['slug'] . '/thumb.jpg',
                'order_index' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('exercise_media')->insert([
                'exercise_id' => $exerciseId,
                'type' => 'video',
                'url' => 'https://example.com/exercises/' . $exercise['slug'] . '/demo.mp4',
                'thumb_url' => 'https://example.com/exercises/' . $exercise['slug'] . '/video_thumb.jpg',
                'duration_sec' => 30,
                'order_index' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

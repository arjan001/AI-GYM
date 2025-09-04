<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'goal' => 'strength',
                'name' => 'Strength Starter A',
                'entry_rule' => json_encode(['activity_min' => 1, 'activity_max' => 4]),
                'blocks' => json_encode([
                    ['region' => 'legs', 'moves' => ['bodyweight-squat'], 'volume' => ['sets' => 3, 'reps' => 10, 'rest_sec' => 60]],
                    ['region' => 'back', 'moves' => ['dumbbell-row'], 'volume' => ['sets' => 3, 'reps' => 10, 'rest_sec' => 60]],
                    ['region' => 'core', 'moves' => ['plank'], 'volume' => ['sets' => 3, 'secs' => 30, 'rest_sec' => 45]],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'goal' => 'mobility',
                'name' => 'Mobility Flow A',
                'entry_rule' => json_encode(['activity_min' => 1, 'activity_max' => 6]),
                'blocks' => json_encode([
                    ['region' => 'legs', 'moves' => ['lunges'], 'volume' => ['sets' => 2, 'reps' => 8, 'rest_sec' => 45]],
                    ['region' => 'core', 'moves' => ['bridge'], 'volume' => ['sets' => 3, 'secs' => 20, 'rest_sec' => 30]],
                    ['region' => 'core', 'moves' => ['plank'], 'volume' => ['sets' => 2, 'secs' => 20, 'rest_sec' => 30]],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'goal' => 'fat_loss',
                'name' => 'Fat Loss Circuit A',
                'entry_rule' => json_encode(['activity_min' => 1, 'activity_max' => 8]),
                'blocks' => json_encode([
                    ['region' => 'legs', 'moves' => ['bodyweight-squat'], 'volume' => ['sets' => 3, 'reps' => 12, 'rest_sec' => 30]],
                    ['region' => 'chest', 'moves' => ['push-up'], 'volume' => ['sets' => 3, 'reps' => 8, 'rest_sec' => 30]],
                    ['region' => 'core', 'moves' => ['mountain-climber'], 'volume' => ['sets' => 3, 'secs' => 30, 'rest_sec' => 30]],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'goal' => 'rehab',
                'name' => 'Rehab Foundation A',
                'entry_rule' => json_encode(['activity_min' => 1, 'activity_max' => 3]),
                'blocks' => json_encode([
                    ['region' => 'legs', 'moves' => ['bridge'], 'volume' => ['sets' => 3, 'secs' => 15, 'rest_sec' => 60]],
                    ['region' => 'core', 'moves' => ['plank'], 'volume' => ['sets' => 2, 'secs' => 15, 'rest_sec' => 60]],
                    ['region' => 'legs', 'moves' => ['wall-sit'], 'volume' => ['sets' => 2, 'secs' => 20, 'rest_sec' => 60]],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('plan_templates')->insert($templates);
    }
}

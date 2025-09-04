<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\SessionEngine;
use App\Models\User;
use App\Models\Exercise;
use App\Models\Session;
use App\Models\SessionStep;

class SessionEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Run migrations
        $this->artisan('migrate');
        // Seed minimal exercises
        Exercise::factory()->create([
            'slug' => 'bodyweight-squat',
            'title' => 'Bodyweight Squat',
            'level' => 'beginner',
            'target_goals' => ['fat_loss','strength'],
        ]);
        Exercise::factory()->create([
            'slug' => 'push-up',
            'title' => 'Push Up',
            'level' => 'beginner',
            'target_goals' => ['strength'],
        ]);
    }

    public function test_start_session_creates_session_and_steps()
    {
        $user = User::factory()->create(['goal' => 'fat_loss']);
        $engine = app(SessionEngine::class);

        $session = $engine->startSession($user, 'fat_loss');

        $this->assertInstanceOf(Session::class, $session);
        $this->assertEquals($user->id, $session->user_id);
        $this->assertEquals('fat_loss', $session->goal);
        $this->assertGreaterThan(0, $session->steps()->count());
    }

    public function test_complete_set_progresses_and_completes_step()
    {
        $user = User::factory()->create(['goal' => 'strength']);
        $engine = app(SessionEngine::class);
        $session = $engine->startSession($user, 'strength');

        $current = $engine->getCurrentExercise($user);
        $this->assertInstanceOf(SessionStep::class, $current);

        $targetSets = $current->prescribed['sets'] ?? 3;
        for ($i = 1; $i <= $targetSets; $i++) {
            $engine->completeSet($user, $current, 7, $current->prescribed['reps'] ?? 10);
        }

        $current->refresh();
        $this->assertEquals('completed', $current->status);
    }

    public function test_end_session_marks_completed()
    {
        $user = User::factory()->create(['goal' => 'strength']);
        $engine = app(SessionEngine::class);
        $session = $engine->startSession($user, 'strength');

        $engine->endSession($session);
        $session->refresh();

        $this->assertEquals('completed', $session->status);
        $this->assertNotNull($session->completed_at);
    }
}
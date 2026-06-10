<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GpaCalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_dashboard_returns_gpa_summary(): void
    {
        $this->seed();

        $student = User::where('email', 'student@example.com')->firstOrFail();

        Sanctum::actingAs($student);

        $this->getJson('/api/student/dashboard')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.summary.registered_credits', 19)
            ->assertJsonPath('data.summary.earned_credits', 16)
            ->assertJsonPath('data.summary.gpa_credits', 16)
            ->assertJsonPath('data.summary.semester_gpa', 4);
    }
}

<?php

namespace Tests\Feature;

use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_user_can_login(): void
    {
        User::factory()->create([
            'email' => 'approved@example.com',
            'password' => Hash::make('password'),
            'status' => 'approved',
            'role' => 'student',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'approved@example.com',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => ['token', 'token_type', 'user' => ['id', 'email', 'role', 'status']],
            ]);
    }

    public function test_approved_user_can_login_with_email_username(): void
    {
        User::factory()->create([
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'status' => 'approved',
            'role' => 'student',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'student',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'student@example.com');
    }

    public function test_approved_user_can_login_with_account_name(): void
    {
        User::factory()->create([
            'name' => 'Demo Student',
            'email' => 'named.student@example.com',
            'password' => Hash::make('password'),
            'status' => 'approved',
            'role' => 'student',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'demo student',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'named.student@example.com');
    }

    public function test_approved_student_can_login_with_student_code(): void
    {
        $user = User::factory()->student()->create([
            'email' => 'student.code@example.com',
            'password' => Hash::make('password'),
            'status' => 'approved',
        ]);

        StudentProfile::factory()->create([
            'user_id' => $user->id,
            'student_code' => '66000001',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => '66000001',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'student.code@example.com');
    }

    public function test_approved_teacher_can_login_with_teacher_code(): void
    {
        $user = User::factory()->teacher()->create([
            'email' => 'teacher.code@example.com',
            'password' => Hash::make('password'),
            'status' => 'approved',
        ]);

        TeacherProfile::factory()->create([
            'user_id' => $user->id,
            'teacher_code' => 'T00001',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'T00001',
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'teacher.code@example.com');
    }

    public function test_pending_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'pending@example.com',
            'password' => Hash::make('password'),
            'status' => 'pending',
            'role' => 'student',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'pending@example.com',
            'password' => 'password',
        ]);

        $response
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_registration_creates_pending_student_user(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'New Student',
            'email' => 'new.student@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
            'student_code' => '67000001',
            'faculty' => 'Engineering',
            'major' => 'Computer Engineering',
            'curriculum_year' => '2567',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('student_profiles', [
            'student_code' => '67000001',
        ]);
    }
}

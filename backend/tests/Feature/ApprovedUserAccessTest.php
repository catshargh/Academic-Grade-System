<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApprovedUserAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_authenticated_user_cannot_access_protected_routes(): void
    {
        $pendingUser = User::factory()->create([
            'role' => 'student',
            'status' => 'pending',
        ]);

        Sanctum::actingAs($pendingUser);

        $this->getJson('/api/me')
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_approved_authenticated_user_can_access_me_route(): void
    {
        $approvedUser = User::factory()->create([
            'role' => 'student',
            'status' => 'approved',
        ]);

        Sanctum::actingAs($approvedUser);

        $this->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $approvedUser->id);
    }
}

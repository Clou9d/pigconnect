<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Farm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_farmer_can_create_a_farm(): void
    {
        $user = User::factory()->create(['role' => 'farmer']);
        $this->actingAs($user);

        $response = $this->post('/farms', [
            'name' => 'My Test Farm',
            'location' => 'Test Location',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('farms', [
            'name' => 'My Test Farm',
            'user_id' => $user->id,
        ]);
    }

    public function test_farmer_can_view_their_farm(): void
    {
        $user = User::factory()->create(['role' => 'farmer']);
        $farm = Farm::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->get('/farms/' . $farm->id);

        $response->assertStatus(200);
        $response->assertSee($farm->name);
    }

    public function test_farmer_can_update_their_farm(): void
    {
        $user = User::factory()->create(['role' => 'farmer']);
        $farm = Farm::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->put('/farms/' . $farm->id, [
            'name' => 'Updated Farm Name',
            'location' => 'Updated Location',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('farms', [
            'id' => $farm->id,
            'name' => 'Updated Farm Name',
        ]);
    }

    public function test_farmer_can_delete_their_farm(): void
    {
        $user = User::factory()->create(['role' => 'farmer']);
        $farm = Farm::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->delete('/farms/' . $farm->id);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseMissing('farms', ['id' => $farm->id]);
    }

    public function test_other_users_cannot_view_a_farmers_farm(): void
    {
        $owner = User::factory()->create(['role' => 'farmer']);
        $farm = Farm::factory()->create(['user_id' => $owner->id]);

        $notOwner = User::factory()->create();
        $this->actingAs($notOwner);

        $response = $this->get('/farms/' . $farm->id);

        $response->assertStatus(403);
    }
}

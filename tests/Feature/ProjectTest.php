<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_acess_project(): void
    {
        $response = $this->getJson('/api/projects');
        $response->assertUnauthorized();

    }

    public function test_user_cannot_delete_another_users_project(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();

        $project = Project::create([
            'user_id' => $owner->id,
            'title' => 'Projeto privado',
        ]);

        Sanctum::actingAs($anotherUser);

        $response = $this->deleteJson(
            "api/projects/{$project->id}"
        );
        $response->assertForbidden(); // 403

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
        ]);
    }

    public function test_user_cannot_access_another_users_project(): void
    {
        $owner = User::factory()->create();

        $anotherUser = User::factory()->create();

        $project = Project::create([
            'user_id' => $owner->id,
            'title' => 'Projeto privado',
        ]);

        Sanctum::actingAs($anotherUser); // simula um usuario autenticado

        $response = $this->getJson(
            "/api/projects/{$project->id}"
        );

        $response->assertForbidden();
    }

    public function test_user_can_create_project(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/projects', [
            'title' => 'Meu projeto',
            'description' => 'Projeto de teste',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('projects', [
            'user_id' => $user->id,
            'title' => 'Meu projeto',
        ]);
    }
}

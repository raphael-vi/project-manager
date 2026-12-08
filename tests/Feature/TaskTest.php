<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_created_with_categories(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $project = $user->projects()->create([
            'title' => 'Projeto de teste'
        ]);

        $category = Category::create([
            'description' => 'Backend'
        ]);

        $response = $this->postJson('/api/tasks', [
            'project_id' => $project->id,
            'title' => 'Construir API',
            'priority' => 'alta',
            'category_ids' => [$category->id]
        ]);

        $response->assertCreated();

        $response->assertJsonPath('title', 'Construir API');

        $response->assertJsonCount(1, 'categories');

        $this->assertDatabaseHas('category_task', [
            'task_id' => $response->json('id'),
            'category_id' => $category->id
        ]);
    }
}
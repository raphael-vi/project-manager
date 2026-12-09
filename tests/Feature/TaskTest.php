<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_cannot_have_invalid_priority(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = Project::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->postJson('api/tasks', [
            'project_id' => $project->id,
            'title' => 'construir API',
            'priority' => 'pegue_o_gato',

        ]);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['priority']);
    }

    public function test_user_can_delete_own_task(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = Project::factory()->create([
            'user_id' => $user->id,
        ]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
        ]);

        $response = $this->deleteJson("api/tasks/{$task->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);

    }

    public function test_user_can_edit_own_task_without_deleting_categories(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = Project::factory()->create(['user_id' => $user->id]);

        $category = Category::factory()->create();
        $category2 = Category::factory()->create();

        $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'pendente']);

        $task->categories()->attach([
            $category->id,
            $category2->id,
        ]);

        $response = $this->patchJson("/api/tasks/{$task->id}", [
            'status' => 'concluida',
        ]);
        $response->assertOk();
        $response->assertJsonPath('status', 'concluida');
        $response->assertJsonCount(2, 'categories');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'concluida',

        ]);

        $this->assertDatabaseHas('category_task', [
            'task_id' => $task->id,
            'category_id' => $category2->id,
        ]);

        $this->assertDatabaseHas('category_task', [
            'task_id' => $task->id,
            'category_id' => $category->id,
        ]);

    }

    public function test_user_cannot_create_task_in_another_users_project(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        Sanctum::actingAs($anotherUser);

        $project = Project::factory()->create(['user_id' => $user->id]);

        $response = $this->postJson('/api/tasks', [
            'project_id' => $project->id,
            'title' => 'Tarefa não autorizada',
        ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('tasks', [
            'project_id' => $project->id,
            'title' => 'Tarefa não autorizada',
        ]);

    }

    public function test_user_cannot_delete_another_users_task(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        Sanctum::actingAs($anotherUser);

        $project = Project::factory()->create(['user_id' => $user->id]);

        $task = Task::factory()->create(['project_id' => $project->id]);

        $response = $this->deleteJson("/api/tasks/{$task->id}"); // Sanctum é o anotherUser logado, o id deveria ser invalido, não?

        $response->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

    }

    public function test_task_can_be_created_with_categories(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $project = $user->projects()->create([
            'title' => 'Projeto de teste',
        ]);

        $category = Category::create([
            'description' => 'Backend',
        ]);

        $response = $this->postJson('/api/tasks', [
            'project_id' => $project->id,
            'title' => 'Construir API',
            'priority' => 'alta',
            'category_ids' => [$category->id],
        ]);

        $response->assertCreated();

        $response->assertJsonPath('title', 'Construir API');

        $response->assertJsonCount(1, 'categories');

        $this->assertDatabaseHas('category_task', [
            'task_id' => $response->json('id'),
            'category_id' => $category->id,
        ]);
    }
}

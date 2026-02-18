<?php

namespace Tests\Feature\Api;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_lists_tasks(): void
    {
        Task::factory()->count(5)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
                 ->assertJsonCount(5, 'data');
    }

    public function test_api_creates_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'API Task',
            'status' => 'pending',
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'API Task');
    }

    public function test_api_updates_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated via API',
            'status' => 'completed',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.title', 'Updated via API');
    }

    public function test_api_deletes_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_api_validates_task_creation(): void
    {
        $response = $this->postJson('/api/tasks', ['title' => '']);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors('title');
    }
}

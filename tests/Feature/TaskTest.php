<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_index_page_is_displayed(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->get('/tasks');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) =>
            $page->component('Tasks/Index')
                 ->has('tasks', 3)
        );
    }

    public function test_task_create_page_is_displayed(): void
    {
        $response = $this->get('/tasks/create');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Tasks/Create'));
    }

    public function test_task_can_be_created(): void
    {
        $response = $this->post('/tasks', [
            'title' => 'Test Task',
            'status' => 'pending',
        ]);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
    }

    public function test_task_creation_requires_title(): void
    {
        $response = $this->post('/tasks', ['title' => '']);

        $response->assertSessionHasErrors('title');
    }

    public function test_task_edit_page_is_displayed(): void
    {
        $task = Task::factory()->create();

        $response = $this->get("/tasks/{$task->id}/edit");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) =>
            $page->component('Tasks/Edit')
                 ->has('task')
        );
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::factory()->create();

        $response = $this->put("/tasks/{$task->id}", [
            'title' => 'Updated Title',
            'status' => 'completed',
        ]);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated Title']);
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::factory()->create();

        $response = $this->delete("/tasks/{$task->id}");

        $response->assertRedirect('/tasks');
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}

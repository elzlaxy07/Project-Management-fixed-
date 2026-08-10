<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create();
    $this->admin->assignRole('Admin');

    $this->project = Project::create([
        'name' => 'Proyek Uji',
        'status' => 'planned',
        'user_id' => $this->admin->id,
    ]);
});

// =====================================================
// 1. Login
// =====================================================
test('Login: user dengan kredensial benar dapat masuk', function () {
    $user = User::factory()->create(['password' => bcrypt('password')]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

test('Login: kredensial salah ditolak', function () {
    $user = User::factory()->create(['password' => bcrypt('password')]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'salah',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

// =====================================================
// 2. Register
// =====================================================
test('Register: user baru dapat mendaftar dan masuk', function () {
    $this->post('/register', [
        'name' => 'User Baru',
        'email' => 'baru@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect('/dashboard');

    $this->assertDatabaseHas('users', ['email' => 'baru@example.com']);
    $this->assertAuthenticated();
});

// =====================================================
// 3. CRUD Project
// =====================================================
test('Create Project: rute /projects/create tidak tersedia', function () {
    $this->actingAs($this->admin)
        ->get('/projects/create')
        ->assertNotFound();
});

test('Create Project: tidak ada route POST /projects', function () {
    $this->actingAs($this->admin)
        ->post('/projects', ['name' => 'Proyek Baru'])
        ->assertNotFound();
});

test('Edit Project: rute /projects/{id}/edit tidak tersedia', function () {
    $this->actingAs($this->admin)
        ->get('/projects/1/edit')
        ->assertNotFound();
});

test('Delete Project: rute DELETE /projects tidak tersedia', function () {
    $this->actingAs($this->admin)
        ->delete('/projects/1')
        ->assertNotFound();
});

// =====================================================
// 4. CRUD Task
// =====================================================
test('Create Task: admin dapat membuat task baru', function () {
    $this->actingAs($this->admin)
        ->post('/tasks', [
            'name' => 'Task Uji',
            'description' => 'Deskripsi task',
            'status' => 'todo',
            'priority' => 'high',
            'due_date' => '2026-12-31',
            'project_id' => $this->project->id,
            'assigned_to' => $this->admin->id,
        ])->assertRedirect(route('tasks.index'));

    $this->assertDatabaseHas('tasks', ['name' => 'Task Uji', 'status' => 'todo']);
});

test('Create Task: validasi status yang tidak valid ditolak', function () {
    $this->actingAs($this->admin)
        ->post('/tasks', [
            'name' => 'Task Salah',
            'status' => 'bogus',
            'priority' => 'medium',
            'project_id' => $this->project->id,
        ])->assertSessionHasErrors('status');
});

test('Edit Task: admin dapat mengubah task', function () {
    $task = Task::create([
        'name' => 'Task Lama',
        'status' => 'todo',
        'priority' => 'low',
        'project_id' => $this->project->id,
        'assigned_to' => $this->admin->id,
    ]);

    $this->actingAs($this->admin)
        ->put("/tasks/{$task->id}", [
            'name' => 'Task Diubah',
            'status' => 'done',
            'priority' => 'high',
            'project_id' => $this->project->id,
            'assigned_to' => $this->admin->id,
        ])->assertRedirect(route('tasks.index'));

    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'name' => 'Task Diubah', 'status' => 'done']);
});

test('Delete Task: admin dapat menghapus task', function () {
    $task = Task::create([
        'name' => 'Task Hapus',
        'status' => 'todo',
        'priority' => 'medium',
        'project_id' => $this->project->id,
        'assigned_to' => $this->admin->id,
    ]);

    $this->actingAs($this->admin)
        ->delete("/tasks/{$task->id}")
        ->assertRedirect(route('tasks.index'));

    $this->assertSoftDeleted('tasks', ['id' => $task->id]);
});

test('Task: halaman index dapat diakses admin', function () {
    $this->actingAs($this->admin)
        ->get('/tasks')
        ->assertOk()
        ->assertSee('Daftar Tasks');
});

// =====================================================
// 5. Filter / Search
// =====================================================
test('Filter/Search: halaman tasks tidak memiliki form pencarian', function () {
    $this->actingAs($this->admin)
        ->get('/tasks')
        ->assertOk()
        ->assertDontSee('search')
        ->assertDontSee('cari')
        ->assertDontSee('q=');
});
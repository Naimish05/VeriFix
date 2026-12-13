<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admins_receive_403_for_users_and_categories_routes(): void
    {
        $developer = User::factory()->create(['role' => 'developer']);
        $reporter = User::factory()->create(['role' => 'reporter']);
        $category = Category::first();

        foreach ([$developer, $reporter] as $user) {
            $this->actingAs($user)->get('/users')->assertForbidden();
            $this->actingAs($user)->patch("/users/{$reporter->id}/role", ['role' => 'admin'])->assertForbidden();
            $this->actingAs($user)->get('/categories')->assertForbidden();
            $this->actingAs($user)->post('/categories', ['name' => 'Mobile'])->assertForbidden();
            $this->actingAs($user)->delete("/categories/{$category->id}")->assertForbidden();
        }
    }

    public function test_admin_can_view_users_and_change_user_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Boss', 'email' => 'admin@tracker.com']);
        $developer = User::factory()->create(['role' => 'developer', 'name' => 'Dev User', 'email' => 'dev@tracker.com']);
        $reporter = User::factory()->create(['role' => 'reporter', 'name' => 'Normal User', 'email' => 'user@tracker.com']);

        $response = $this->actingAs($admin)->get('/users');
        $response->assertOk();
        $response->assertSee('Dev User');
        $response->assertSee('dev@tracker.com');
        $response->assertSee('Normal User');
        $response->assertSee('user@tracker.com');

        $this->actingAs($admin)
            ->patch("/users/{$reporter->id}/role", ['role' => 'developer'])
            ->assertRedirect('/users');

        $this->assertDatabaseHas('users', [
            'id' => $reporter->id,
            'role' => 'developer',
        ]);

        // Admin cannot demote themselves
        $this->actingAs($admin)
            ->patch("/users/{$admin->id}/role", ['role' => 'reporter'])
            ->assertRedirect('/users')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_add_and_delete_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/categories', ['name' => 'Mobile App'])
            ->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['name' => 'Mobile App']);

        $category = Category::where('name', 'Mobile App')->firstOrFail();

        // Newly added category works when creating a ticket
        $this->actingAs($admin)->post('/tickets', [
            'Title' => 'iOS crash on splash',
            'Description' => 'App closes on iOS 18.',
            'Category' => 'Mobile App',
            'Priority' => 'High',
        ])->assertRedirect('/tickets');

        $this->assertDatabaseHas('Tickets', [
            'Title' => 'iOS crash on splash',
            'Category' => 'Mobile App',
        ]);

        $this->actingAs($admin)
            ->delete("/categories/{$category->id}")
            ->assertRedirect('/categories');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_dashboard_renders_for_authenticated_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $reporter = User::factory()->create(['role' => 'reporter']);

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Dashboard Overview');
        $this->actingAs($reporter)->get('/dashboard')->assertOk()->assertSee('Dashboard Overview');
    }
}

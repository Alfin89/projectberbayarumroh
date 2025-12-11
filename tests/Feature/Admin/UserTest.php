<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->adminUser = User::factory()->admin()->create();
    }

    /** @test */
    public function admin_can_view_users_index_page()
    {
        $response = $this->actingAs($this->adminUser)
                         ->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.users.index');
    }

    /** @test */
    public function admin_can_create_new_user()
    {
        $userData = [
            'name' => 'New Test User',
            'email' => 'newuser@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'user',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.users.store'), $userData);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'New Test User',
            'email' => 'newuser@test.com',
        ]);
    }

    /** @test */
    public function admin_can_edit_existing_user()
    {
        $user = User::factory()->create();
        
        $updatedData = [
            'name' => 'Updated User Name',
            'email' => 'updated@test.com',
            'role' => 'admin',
        ];

        $response = $this->actingAs($this->adminUser)
                         ->put(route('admin.users.update', $user), $updatedData);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated User Name',
            'email' => 'updated@test.com',
            'role' => 'admin',
        ]);
    }

    /** @test */
    public function admin_can_delete_user()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.users.destroy', $user));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    /** @test */
    public function user_requires_valid_data()
    {
        $invalidData = [
            'name' => '', // Required
            'email' => 'invalid-email', // Should be valid email
            'password' => 'short', // Should be at least 8 characters
        ];

        $response = $this->actingAs($this->adminUser)
                         ->post(route('admin.users.store'), $invalidData);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    /** @test */
    public function non_admin_cannot_access_user_management_routes()
    {
        $regularUser = User::factory()->create();

        $user = User::factory()->create();

        // Test index
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.users.index'));
        $response->assertStatus(403);

        // Test create
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.users.create'));
        $response->assertStatus(403);

        // Test store
        $response = $this->actingAs($regularUser)
                         ->post(route('admin.users.store'), []);
        $response->assertStatus(403);

        // Test edit
        $response = $this->actingAs($regularUser)
                         ->get(route('admin.users.edit', $user));
        $response->assertStatus(403);

        // Test update
        $response = $this->actingAs($regularUser)
                         ->put(route('admin.users.update', $user), []);
        $response->assertStatus(403);

        // Test destroy
        $response = $this->actingAs($regularUser)
                         ->delete(route('admin.users.destroy', $user));
        $response->assertStatus(403);
    }

    /** @test */
    public function admin_cannot_delete_themselves()
    {
        $response = $this->actingAs($this->adminUser)
                         ->delete(route('admin.users.destroy', $this->adminUser));

        $response->assertRedirect();
        $response->assertSessionHas('error');

        // User should still exist
        $this->assertDatabaseHas('users', [
            'id' => $this->adminUser->id,
        ]);
    }
}
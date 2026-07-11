<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guest users are redirected to login for protected routes.
     */
    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');

        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/users');
        $response->assertRedirect('/login');

        $response = $this->get('/profile/edit');
        $response->assertRedirect('/login');
    }

    /**
     * Test user login with correct credentials.
     */
    public function test_user_can_login_with_correct_credentials()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test user login fails with incorrect password.
     */
    public function test_user_cannot_login_with_incorrect_password()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test authenticated user can access the dashboard.
     */
    public function test_authenticated_user_can_view_dashboard()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee($user->name);
    }

    /**
     * Test full User CRUD operations.
     */
    public function test_user_crud_operations()
    {
        $admin = User::factory()->create();

        // 1. Read (View list)
        $response = $this->actingAs($admin)->get('/users');
        $response->assertStatus(200);

        // 2. Create (Store)
        $response = $this->actingAs($admin)->post('/users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        
        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);

        // Find the created user
        $user = User::where('email', 'john@example.com')->first();
        $this->assertNotNull($user);

        // 3. Edit & Update
        $response = $this->actingAs($admin)->put("/users/{$user->id}", [
            'name' => 'John Updated',
            'email' => 'john@example.com',
        ]);
        
        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', ['name' => 'John Updated']);

        // 4. Delete
        $response = $this->actingAs($admin)->delete("/users/{$user->id}");
        $response->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['email' => 'john@example.com']);
    }

    /**
     * Test that user cannot delete themselves.
     */
    public function test_user_cannot_delete_self()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete("/users/{$user->id}");
        $response->assertSessionHasErrors();
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    /**
     * Test profile update functionality.
     */
    public function test_user_can_update_profile()
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
        ]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);
    }
}

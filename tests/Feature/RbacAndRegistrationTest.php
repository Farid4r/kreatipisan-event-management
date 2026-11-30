<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RbacAndRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_registration_creates_client_user_profile_and_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Client', 'email' => 'ayu@example.test', 'phone' => '081234567890',
            'password' => 'safe-password', 'password_confirmation' => 'safe-password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $user = User::whereEmail('ayu@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole('client'));
        $this->assertDatabaseHas('clients', ['user_id' => $user->id, 'phone' => '081234567890']);
        $this->assertDatabaseMissing('users', ['email' => 'ayu@example.test', 'password' => 'safe-password']);
    }

    public function test_roles_are_seeded_with_restricted_permissions(): void
    {
        $this->assertDatabaseHas('roles', ['name' => 'admin', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'organizer', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'crew', 'guard_name' => 'web']);
        $this->assertDatabaseHas('roles', ['name' => 'client', 'guard_name' => 'web']);
        $client = Role::findByName('client');
        $this->assertFalse($client->hasPermissionTo('manage roles'));
    }

    public function test_service_seeder_keeps_unpriced_examples_inactive(): void
    {
        $this->seed(ServiceSeeder::class);
        $this->assertDatabaseCount('services', 4);
        $this->assertDatabaseHas('services', ['slug' => 'photography', 'base_price' => 0, 'is_active' => false]);
    }

    public function test_user_cannot_open_another_roles_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole('client');
        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('dashboard.client'));
        $this->get(route('dashboard.client'))->assertOk()->assertSee('Client');
        $this->get(route('dashboard.admin'))->assertForbidden();
        $this->get(route('dashboard.organizer'))->assertForbidden();
        $this->get(route('dashboard.crew'))->assertForbidden();
    }

    public function test_registration_rejects_internal_role_input(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Client', 'email' => 'ayu@example.test', 'phone' => '081234567890',
            'password' => 'safe-password', 'password_confirmation' => 'safe-password', 'role' => 'admin',
        ]);
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs(User::whereEmail('ayu@example.test')->firstOrFail());
        $this->assertDatabaseMissing('model_has_roles', ['role_id' => Role::findByName('admin')->id]);
    }
}

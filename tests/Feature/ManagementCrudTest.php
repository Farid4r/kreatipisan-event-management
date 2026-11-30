<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Event;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ManagementCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_organizer_can_search_filter_and_manage_services(): void
    {
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $this->actingAs($organizer);

        $this->post(route('manage.services.store'), [
            'name' => 'Photography', 'slug' => 'photography', 'base_price' => '1250000', 'is_active' => '1',
        ])->assertRedirect();
        $service = Service::whereSlug('photography')->firstOrFail();
        $this->assertDatabaseHas('services', ['slug' => 'photography', 'is_active' => true]);
        $this->get(route('manage.services.index', ['search' => 'photo', 'status' => 'active']))->assertOk()->assertSee('Photography');
        $this->put(route('manage.services.update', $service), [
            'name' => 'Wedding Photography', 'slug' => 'photography', 'base_price' => '0', 'is_active' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('services', ['id' => $service->id, 'name' => 'Wedding Photography', 'base_price' => 0]);
        $this->delete(route('manage.services.destroy', $service))->assertRedirect(route('manage.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_service_in_use_is_deactivated_instead_of_deleted(): void
    {
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $clientUser = User::factory()->create();
        $clientUser->assignRole('client');
        $client = Client::create(['user_id' => $clientUser->id, 'phone' => '08123456789']);
        $service = Service::create(['name' => 'Photo', 'slug' => 'photo', 'base_price' => 100, 'is_active' => true]);
        $event = Event::create([
            'client_id' => $client->id, 'event_name' => 'Wedding', 'groom_name' => 'A', 'bride_name' => 'B',
            'event_date' => '2027-01-01', 'start_time' => '10:00', 'end_time' => '12:00', 'venue' => 'Hall',
            'venue_address' => 'Street', 'status' => 'pending',
        ]);
        $event->services()->attach($service->id, ['agreed_price' => 100]);

        $this->actingAs($organizer)->delete(route('manage.services.destroy', $service))
            ->assertSessionHas('status', 'Layanan dinonaktifkan karena sudah digunakan pada riwayat acara.');
        $this->assertDatabaseHas('services', ['id' => $service->id, 'is_active' => false]);
    }

    public function test_organizer_can_create_update_search_and_remove_client_account(): void
    {
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $this->actingAs($organizer);

        $this->post(route('manage.clients.store'), [
            'name' => 'Ayu Client', 'email' => 'ayu@example.test', 'phone' => '08123456789',
            'address' => 'Bandung', 'notes' => 'Kontak sore hari', 'password' => 'safe-password',
            'password_confirmation' => 'safe-password',
        ])->assertRedirect();

        $user = User::whereEmail('ayu@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole('client'));
        $client = $user->client;
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'phone' => '08123456789']);
        $this->get(route('manage.clients.index', ['search' => '08123456789']))->assertOk()->assertSee('Ayu Client');
        $this->put(route('manage.clients.update', $client), [
            'name' => 'Ayu Updated', 'email' => 'ayu@example.test', 'phone' => '08111111111',
            'address' => 'Jakarta', 'notes' => '',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Ayu Updated']);
        $this->delete(route('manage.clients.destroy', $client))->assertRedirect(route('manage.clients.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    public function test_client_with_event_history_cannot_be_deleted_and_clients_cannot_access_management(): void
    {
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $clientUser = User::factory()->create();
        $clientUser->assignRole('client');
        $client = Client::create(['user_id' => $clientUser->id, 'phone' => '08123456789']);
        $event = Event::create([
            'client_id' => $client->id, 'event_name' => 'Wedding', 'groom_name' => 'A', 'bride_name' => 'B',
            'event_date' => '2027-01-01', 'start_time' => '10:00', 'end_time' => '12:00', 'venue' => 'Hall',
            'venue_address' => 'Street', 'status' => 'pending',
        ]);
        $service = Service::create(['name' => 'Photo', 'slug' => 'photo-history', 'base_price' => 100, 'is_active' => true]);
        $event->services()->attach($service->id, ['agreed_price' => 100]);

        $this->actingAs($organizer)->get(route('manage.clients.show', $client))->assertOk()->assertSee('Wedding')->assertSee('Photo');

        $this->delete(route('manage.clients.destroy', $client))->assertSessionHasErrors('client');
        $this->assertDatabaseHas('clients', ['id' => $client->id]);

        $this->actingAs($clientUser)->get(route('manage.clients.index'))->assertForbidden();
        $this->get(route('manage.services.index'))->assertForbidden();
    }

    public function test_duplicate_service_slug_and_client_email_are_rejected(): void
    {
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $user = User::factory()->create(['email' => 'used@example.test']);
        $user->assignRole('client');
        Client::create(['user_id' => $user->id, 'phone' => '08123456789']);
        Service::create(['name' => 'First', 'slug' => 'same-slug', 'base_price' => 0, 'is_active' => true]);

        $this->actingAs($organizer)->from(route('manage.services.create'))->post(route('manage.services.store'), [
            'name' => 'Second', 'slug' => 'same-slug', 'base_price' => '10', 'is_active' => '1',
        ])->assertSessionHasErrors('slug');
        $this->from(route('manage.clients.create'))->post(route('manage.clients.store'), [
            'name' => 'Duplicate', 'email' => 'used@example.test', 'phone' => '08100000000',
            'password' => 'safe-password', 'password_confirmation' => 'safe-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_service_read_permission_does_not_grant_write_access(): void
    {
        $role = Role::create(['name' => 'service-reader', 'guard_name' => 'web']);
        $role->givePermissionTo('view managed services');
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)->get(route('manage.services.index'))->assertOk();
        $this->get(route('manage.services.create'))->assertForbidden();
        $this->get(route('manage.services.show', Service::create([
            'name' => 'Photo', 'slug' => 'reader-photo', 'base_price' => 0, 'is_active' => true,
        ])))->assertOk();
        $this->get(route('manage.services.edit', Service::first()))->assertForbidden();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Event;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingStatusChanged;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAndEventManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_client_booking_stores_active_service_price_snapshots_and_a_notification(): void
    {
        [$user, $client] = $this->client();
        $photo = $this->service('Photography', 'photography', 1250000);
        $video = $this->service('Videography', 'videography', 2500000);
        $inactive = $this->service('Inactive', 'inactive', 900000, false);

        $this->actingAs($user)->get(route('bookings.create'))->assertOk()->assertSee('Photography');
        $response = $this->actingAs($user)->post(route('bookings.store'), $this->bookingData($client, [$photo->id, $video->id]));
        $event = Event::firstOrFail();
        $response->assertRedirect(route('bookings.show', $event));

        $this->assertSame('pending', $event->status);
        $this->assertDatabaseHas('event_services', ['event_id' => $event->id, 'service_id' => $photo->id, 'agreed_price' => 1250000]);
        $this->assertDatabaseHas('event_services', ['event_id' => $event->id, 'service_id' => $video->id, 'agreed_price' => 2500000]);
        $this->assertDatabaseMissing('event_services', ['event_id' => $event->id, 'service_id' => $inactive->id]);
        $this->assertSame(1, $user->notifications()->count());
        $this->get(route('bookings.show', $event))->assertOk()->assertSee('Rp 3.750.000')->assertSee('menunggu konfirmasi');

        $photo->update(['base_price' => 3000000]);
        $this->assertEquals(1250000, $event->fresh()->services()->whereKey($photo->id)->firstOrFail()->pivot->agreed_price);
    }

    public function test_client_booking_validates_time_range_active_services_and_required_selection(): void
    {
        [$user, $client] = $this->client();
        $active = $this->service('Photo', 'photo', 120000);
        $inactive = $this->service('Video', 'video', 200000, false);
        $this->actingAs($user);

        $this->from(route('bookings.create'))->post(route('bookings.store'), $this->bookingData($client, [$inactive->id]))->assertSessionHasErrors('services.0');
        $this->from(route('bookings.create'))->post(route('bookings.store'), $this->bookingData($client, []))->assertSessionHasErrors('services');
        $data = $this->bookingData($client, [$active->id]);
        $data['end_time'] = '09:00';
        $this->from(route('bookings.create'))->post(route('bookings.store'), $data)->assertSessionHasErrors('end_time');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_client_can_only_view_their_own_booking(): void
    {
        [$firstUser] = $this->client('first@example.test');
        [, $otherClient] = $this->client('second@example.test');
        $event = $this->event($otherClient);

        $this->actingAs($firstUser)->get(route('bookings.index'))->assertOk()->assertDontSee($event->event_name);
        $this->get(route('bookings.show', $event))->assertNotFound();
    }

    public function test_organizer_confirms_or_rejects_pending_booking_and_notifies_client(): void
    {
        [$clientUser, $client] = $this->client();
        $event = $this->event($client);
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');

        $this->actingAs($organizer)->get(route('manage.bookings.index'))->assertOk()->assertSee($event->event_name);
        $this->get(route('manage.bookings.show', $event))->assertOk()->assertSee('Konfirmasi');
        $this->post(route('manage.bookings.confirm', $event))->assertRedirect();
        $event->refresh();
        $this->assertSame('confirmed', $event->status);
        $this->assertSame($organizer->id, $event->confirmed_by);
        $this->assertNotNull($event->confirmed_at);
        $this->assertSame('confirmed', $clientUser->notifications()->firstOrFail()->data['status']);
        $this->post(route('manage.bookings.confirm', $event))->assertSessionHasErrors('status');

        $secondEvent = $this->event($client, 'Second booking');
        $this->post(route('manage.bookings.reject', $secondEvent))->assertSessionHasErrors('rejection_reason');
        $this->post(route('manage.bookings.reject', $secondEvent), ['rejection_reason' => 'Tanggal tidak tersedia.'])->assertRedirect();
        $this->assertSame('rejected', $secondEvent->fresh()->status);
        $this->assertSame('Tanggal tidak tersedia.', $secondEvent->fresh()->rejection_reason);
        $this->assertTrue($clientUser->notifications()->where('data->status', 'rejected')->exists());
    }

    public function test_organizer_event_crud_preserves_existing_snapshots_and_prices_new_services(): void
    {
        [$clientUser, $client] = $this->client();
        $photo = $this->service('Photo', 'photo-event', 1000000);
        $video = $this->service('Video', 'video-event', 2000000);
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $this->actingAs($organizer);

        $this->get(route('manage.events.create'))->assertOk()->assertSee('Tambah acara');
        $this->post(route('manage.events.store'), $this->bookingData($client, [$photo->id]))->assertRedirect();
        $event = Event::firstOrFail();
        $this->assertSame('pending', $event->status);
        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Layanan dan harga snapshot');
        $this->get(route('manage.events.edit', $event))->assertOk()->assertSee('Ubah acara');
        $photo->update(['base_price' => 1500000]);

        $updated = $this->bookingData($client, [$photo->id, $video->id]);
        $updated['event_name'] = 'Wedding updated';
        $this->put(route('manage.events.update', $event), $updated)->assertRedirect();
        $this->assertDatabaseHas('event_services', ['event_id' => $event->id, 'service_id' => $photo->id, 'agreed_price' => 1000000]);
        $this->assertDatabaseHas('event_services', ['event_id' => $event->id, 'service_id' => $video->id, 'agreed_price' => 2000000]);
        $this->get(route('manage.events.index', ['search' => 'Wedding updated', 'status' => 'pending']))->assertOk()->assertSee('Wedding updated');
    }

    public function test_event_status_transitions_and_delete_rules_preserve_operational_history(): void
    {
        [$clientUser, $client] = $this->client();
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $this->actingAs($organizer);

        $event = $this->event($client);
        $this->patch(route('manage.events.status', $event), ['status' => 'in_progress'])->assertSessionHasErrors('status');
        $this->post(route('manage.bookings.confirm', $event))->assertRedirect();
        $this->patch(route('manage.events.status', $event), ['status' => 'in_progress'])->assertRedirect();
        $this->assertSame('in_progress', $event->fresh()->status);
        $this->patch(route('manage.events.status', $event), ['status' => 'completed'])->assertRedirect();
        $this->patch(route('manage.events.status', $event), ['status' => 'pending'])->assertSessionHasErrors('status');

        $withSchedule = $this->event($client, 'Scheduled wedding');
        $withSchedule->schedules()->create(['activity_name' => 'Ceremony', 'start_time' => '10:00', 'end_time' => '11:00', 'sequence' => 1]);
        $this->delete(route('manage.events.destroy', $withSchedule))->assertSessionHasErrors('event');
        $this->assertDatabaseHas('events', ['id' => $withSchedule->id]);

        $eligible = $this->event($client, 'Pending wedding');
        $service = $this->service('Photo', 'pending-photo', 500000);
        $eligible->syncServicesWithPriceSnapshots(collect([$service]));
        $clientUser->notify(new BookingStatusChanged($eligible->id, $eligible->event_name, 'pending', 'Booking pending.'));
        $this->delete(route('manage.events.destroy', $eligible))->assertRedirect(route('manage.events.index'));
        $this->assertDatabaseMissing('events', ['id' => $eligible->id]);
        $this->assertDatabaseMissing('event_services', ['event_id' => $eligible->id]);
        $this->assertFalse($clientUser->notifications()->where('data->event_id', $eligible->id)->exists());
    }

    public function test_role_permissions_block_clients_and_organizers_from_the_wrong_flows(): void
    {
        [$clientUser] = $this->client();
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');

        $this->actingAs($clientUser)->get(route('manage.events.index'))->assertForbidden();
        $this->actingAs($organizer)->get(route('bookings.create'))->assertForbidden();
        $this->get(route('bookings.index'))->assertForbidden();
    }

    private function client(string $email = 'client@example.test'): array
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('client');
        $client = Client::create(['user_id' => $user->id, 'phone' => '08123456789']);

        return [$user, $client];
    }

    private function service(string $name, string $slug, int $price, bool $active = true): Service
    {
        return Service::create(['name' => $name, 'slug' => $slug, 'base_price' => $price, 'is_active' => $active]);
    }

    private function event(Client $client, string $name = 'Wedding booking'): Event
    {
        return Event::create([
            'client_id' => $client->id,
            'event_name' => $name,
            'groom_name' => 'Bima',
            'bride_name' => 'Sari',
            'event_date' => '2027-05-12',
            'start_time' => '10:00',
            'end_time' => '15:00',
            'venue' => 'Gedung Melati',
            'venue_address' => 'Jalan Melati 1',
            'status' => 'pending',
        ]);
    }

    private function bookingData(Client $client, array $services): array
    {
        return [
            'client_id' => $client->id,
            'event_name' => 'Wedding booking',
            'groom_name' => 'Bima',
            'bride_name' => 'Sari',
            'event_date' => '2027-05-12',
            'start_time' => '10:00',
            'end_time' => '15:00',
            'venue' => 'Gedung Melati',
            'venue_address' => 'Jalan Melati 1',
            'services' => $services,
            'notes' => 'No extra details',
        ];
    }
}

<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CrewProfile;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_organizer_can_create_edit_delete_and_order_rundown_items(): void
    {
        $client = $this->client();
        $event = $this->event($client, 'pending');
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $this->actingAs($organizer);

        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Tambah rundown');
        $invalid = $this->post(route('manage.events.schedules.store', $event), $this->scheduleData('Invalid', '10:00', '09:00', 1));
        $invalid->assertSessionHasErrors('end_time');

        $this->post(route('manage.events.schedules.store', $event), $this->scheduleData('Resepsi', '12:00', '13:00', 2))->assertRedirect();
        $this->post(route('manage.events.schedules.store', $event), $this->scheduleData('Akad', '10:00', '11:00', 1))->assertRedirect();
        $ordered = $event->schedules()->get();
        $this->assertSame(['Akad', 'Resepsi'], $ordered->pluck('activity_name')->all());
        $schedule = $ordered->first();

        $this->put(route('manage.events.schedules.update', [$event, $schedule]), $this->scheduleData('Akad Nikah', '10:00', '11:00', 3))->assertRedirect();
        $this->assertDatabaseHas('event_schedules', ['id' => $schedule->id, 'activity_name' => 'Akad Nikah', 'sequence' => 3]);
        $this->delete(route('manage.events.schedules.destroy', [$event, $schedule]))->assertRedirect();
        $this->assertDatabaseMissing('event_schedules', ['id' => $schedule->id]);
    }

    public function test_schedule_routes_require_permissions_and_enforce_nested_event_ownership(): void
    {
        $client = $this->client();
        $event = $this->event($client, 'confirmed');
        $otherEvent = $this->event($client, 'confirmed', 'Other wedding');
        $schedule = $event->schedules()->create($this->scheduleData('Akad', '10:00', '11:00', 1));
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $clientUser = $client->user;

        $this->actingAs($clientUser)->post(route('manage.events.schedules.store', $event), $this->scheduleData('Unauthorized', '12:00', '13:00', 2))->assertForbidden();
        $this->actingAs($organizer)->put(route('manage.events.schedules.update', [$otherEvent, $schedule]), $this->scheduleData('Moved', '10:00', '11:00', 2))->assertNotFound();
        $this->delete(route('manage.events.schedules.destroy', [$otherEvent, $schedule]))->assertNotFound();
        $this->assertDatabaseHas('event_schedules', ['id' => $schedule->id, 'event_id' => $event->id, 'activity_name' => 'Akad']);
    }

    public function test_client_sees_only_own_confirmed_schedules(): void
    {
        $client = $this->client();
        $otherClient = $this->client('other@example.test');
        $confirmed = $this->event($client, 'confirmed', 'Confirmed wedding');
        $pending = $this->event($client, 'pending', 'Pending wedding');
        $other = $this->event($otherClient, 'confirmed', 'Other client wedding');
        $confirmed->schedules()->create($this->scheduleData('Akad', '10:00', '11:00', 1));
        $pending->schedules()->create($this->scheduleData('Private pending item', '12:00', '13:00', 1));
        $other->schedules()->create($this->scheduleData('Other client item', '14:00', '15:00', 1));

        $this->actingAs($client->user)->get(route('calendar.index', ['month' => '2027-05']))
            ->assertOk()->assertSee('Confirmed wedding')->assertDontSee('Pending wedding')->assertDontSee('Other client wedding');
        $this->get(route('calendar.events.show', $confirmed))->assertOk()->assertSee('Akad');
        $this->get(route('calendar.events.show', $pending))->assertNotFound();
        $this->get(route('calendar.events.show', $other))->assertNotFound();
        $this->get(route('bookings.show', $confirmed))->assertOk()->assertSee('Rundown acara')->assertSee('Akad');
    }

    public function test_crew_sees_only_schedules_for_assigned_events(): void
    {
        $client = $this->client();
        $assigned = $this->event($client, 'confirmed', 'Assigned wedding');
        $unassigned = $this->event($client, 'confirmed', 'Unassigned wedding');
        $assigned->schedules()->create($this->scheduleData('Crew rundown', '10:00', '11:00', 1));
        $profile = CrewProfile::create(['user_id' => ($crew = User::factory()->create())->id, 'specialization' => 'Photography']);
        $crew->assignRole('crew');
        $assigned->assignments()->create(['crew_profile_id' => $profile->id, 'position' => 'Photographer']);

        $this->actingAs($crew)->get(route('calendar.index', ['month' => '2027-05']))
            ->assertOk()->assertSee('Assigned wedding')->assertDontSee('Unassigned wedding');
        $this->get(route('calendar.events.show', $assigned))->assertOk()->assertSee('Crew rundown');
        $this->get(route('calendar.events.show', $unassigned))->assertNotFound();
        $this->get(route('manage.events.show', $assigned))->assertForbidden();
    }

    public function test_calendar_excludes_unconfirmed_and_cancelled_events(): void
    {
        $client = $this->client();
        $organizer = User::factory()->create();
        $organizer->assignRole('organizer');
        $this->event($client, 'confirmed', 'Confirmed event');
        $this->event($client, 'in_progress', 'Ongoing event');
        $this->event($client, 'completed', 'Completed event');
        $this->event($client, 'pending', 'Pending event');
        $this->event($client, 'cancelled', 'Cancelled event');

        $this->actingAs($organizer)->get(route('calendar.index', ['month' => '2027-05']))
            ->assertOk()->assertSee('Confirmed event')->assertSee('Ongoing event')->assertSee('Completed event')
            ->assertDontSee('Pending event')->assertDontSee('Cancelled event');
        $this->get(route('calendar.index', ['month' => 'not-a-month']))->assertSessionHasErrors('month');
    }

    private function client(string $email = 'client@example.test'): Client
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('client');

        return Client::create(['user_id' => $user->id, 'phone' => '08123456789']);
    }

    private function event(Client $client, string $status, string $name = 'Wedding event'): Event
    {
        return Event::create([
            'client_id' => $client->id,
            'event_name' => $name,
            'groom_name' => 'Bima',
            'bride_name' => 'Sari',
            'event_date' => '2027-05-12',
            'start_time' => '09:00',
            'end_time' => '16:00',
            'venue' => 'Gedung Melati',
            'venue_address' => 'Jalan Melati',
            'status' => $status,
        ]);
    }

    private function scheduleData(string $name, string $start, string $end, int $sequence): array
    {
        return ['activity_name' => $name, 'start_time' => $start, 'end_time' => $end, 'description' => null, 'sequence' => $sequence];
    }
}

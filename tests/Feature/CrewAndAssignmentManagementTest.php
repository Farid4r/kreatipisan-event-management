<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CrewProfile;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrewAndAssignmentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_organizer_can_create_search_update_and_delete_crew_profiles(): void
    {
        $organizer = $this->organizer();
        $this->actingAs($organizer);
        $this->get(route('manage.crew.create'))->assertOk()->assertSee('Tambah kru');
        $this->post(route('manage.crew.store'), $this->crewData())->assertRedirect();

        $crew = CrewProfile::with('user')->firstOrFail();
        $this->assertTrue($crew->user->hasRole('crew'));
        $this->get(route('manage.crew.index', ['search' => 'Aruna', 'specialization' => 'Photography']))->assertOk()->assertSee('Aruna Crew');
        $this->get(route('manage.crew.show', $crew))->assertOk()->assertSee('Photography');
        $this->get(route('manage.crew.edit', $crew))->assertOk()->assertSee('Ubah kru');

        $updated = $this->crewData();
        $updated['name'] = 'Aruna Updated';
        $updated['email'] = 'aruna-updated@example.test';
        $updated['specialization'] = 'Videography';
        unset($updated['password'], $updated['password_confirmation']);
        $this->put(route('manage.crew.update', $crew), $updated)->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $crew->user_id, 'name' => 'Aruna Updated', 'email' => 'aruna-updated@example.test']);
        $this->assertDatabaseHas('crew_profiles', ['id' => $crew->id, 'specialization' => 'Videography']);

        $unassigned = $this->crew('unused@example.test');
        $unassignedUserId = $unassigned->user_id;
        $this->delete(route('manage.crew.destroy', $unassigned))->assertRedirect(route('manage.crew.index'));
        $this->assertDatabaseMissing('crew_profiles', ['id' => $unassigned->id]);
        $this->assertDatabaseMissing('users', ['id' => $unassignedUserId]);
    }

    public function test_organizer_assigns_crew_notifies_and_updates_assignment_status(): void
    {
        $client = $this->client();
        $event = $this->event($client, 'confirmed');
        $crew = $this->crew();
        $organizer = $this->organizer();
        $this->actingAs($organizer);

        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Kru yang ditugaskan')->assertSee('Tambah kru ke acara');
        $this->post(route('manage.events.assignments.store', $event), ['crew_profile_id' => $crew->id, 'position' => 'Fotografer'])->assertRedirect();
        $assignment = $event->assignments()->firstOrFail();
        $this->assertSame('assigned', $assignment->status);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $crew->user_id, 'data->event_id' => $event->id, 'data->status' => 'assigned']);
        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('aruna@example.test')->assertSee('Fotografer');

        $this->from(route('manage.events.show', $event))->post(route('manage.events.assignments.store', $event), ['crew_profile_id' => $crew->id, 'position' => 'Videografer'])->assertSessionHasErrors('crew_profile_id');
        $this->patch(route('manage.events.assignments.update', [$event, $assignment]), ['status' => 'accepted'])->assertRedirect();
        $this->assertSame('accepted', $assignment->fresh()->status);
        $this->assertSame(2, $crew->user->notifications()->count());
        $this->patch(route('manage.events.assignments.update', [$event, $assignment]), ['status' => 'unknown'])->assertSessionHasErrors('status');
    }

    public function test_assignments_reject_overlaps_allow_back_to_back_events_and_require_confirmed_event(): void
    {
        $client = $this->client();
        $crew = $this->crew();
        $organizer = $this->organizer();
        $first = $this->event($client, 'confirmed', 'First event', '09:00', '12:00');
        $overlap = $this->event($client, 'confirmed', 'Overlap event', '10:00', '11:00');
        $adjacent = $this->event($client, 'confirmed', 'Adjacent event', '12:00', '14:00');
        $pending = $this->event($client, 'pending', 'Pending event', '15:00', '17:00');
        $this->actingAs($organizer)->post(route('manage.events.assignments.store', $first), ['crew_profile_id' => $crew->id, 'position' => 'Fotografer'])->assertRedirect();
        $firstAssignment = $first->assignments()->firstOrFail();

        $this->post(route('manage.events.assignments.store', $overlap), ['crew_profile_id' => $crew->id, 'position' => 'Fotografer'])->assertSessionHasErrors('crew_profile_id');
        $this->post(route('manage.events.assignments.store', $adjacent), ['crew_profile_id' => $crew->id, 'position' => 'Fotografer'])->assertRedirect();
        $this->patch(route('manage.events.assignments.update', [$first, $firstAssignment]), ['status' => 'declined'])->assertRedirect();
        $this->post(route('manage.events.assignments.store', $overlap), ['crew_profile_id' => $crew->id, 'position' => 'Fotografer'])->assertRedirect();
        $this->post(route('manage.events.assignments.store', $pending), ['crew_profile_id' => $crew->id, 'position' => 'Fotografer'])->assertSessionHasErrors('event');
        $this->assertDatabaseCount('event_assignments', 3);
    }

    public function test_crew_can_view_only_own_schedule_and_profiles_with_assignment_history_cannot_be_deleted(): void
    {
        $client = $this->client();
        $own = $this->crew('own@example.test');
        $other = $this->crew('other@example.test');
        $event = $this->event($client, 'confirmed', 'Own assigned event');
        $otherEvent = $this->event($client, 'confirmed', 'Other assigned event', '17:00', '19:00');
        $assignment = $event->assignments()->create(['crew_profile_id' => $own->id, 'position' => 'Fotografer', 'status' => 'assigned']);
        $otherEvent->assignments()->create(['crew_profile_id' => $other->id, 'position' => 'Videografer', 'status' => 'accepted']);
        $organizer = $this->organizer();

        $this->actingAs($own->user)->get(route('crew.schedule.index'))->assertOk()->assertSee('Own assigned event')->assertDontSee('Other assigned event');
        $this->get(route('calendar.index', ['month' => '2027-05']))->assertOk()->assertSee('Own assigned event')->assertDontSee('Other assigned event');
        $this->get(route('calendar.events.show', $event))->assertOk()->assertSee('Own assigned event');
        $this->get(route('calendar.events.show', $otherEvent))->assertNotFound();
        $this->get(route('manage.crew.index'))->assertForbidden();
        $this->patch(route('manage.events.assignments.update', [$event, $assignment]), ['status' => 'declined'])->assertForbidden();

        $this->actingAs($organizer)->delete(route('manage.crew.destroy', $own))->assertSessionHasErrors('crew');
        $this->assertDatabaseHas('crew_profiles', ['id' => $own->id]);
    }

    private function organizer(): User
    {
        $user = User::factory()->create();
        $user->assignRole('organizer');

        return $user;
    }

    private function client(): Client
    {
        $user = User::factory()->create();
        $user->assignRole('client');

        return Client::create(['user_id' => $user->id, 'phone' => '08123456789']);
    }

    private function crew(string $email = 'aruna@example.test'): CrewProfile
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('crew');

        return CrewProfile::create(['user_id' => $user->id, 'specialization' => 'Photography', 'contact_information' => '08123456789']);
    }

    private function event(Client $client, string $status, string $name = 'Wedding event', string $start = '09:00', string $end = '16:00'): Event
    {
        return Event::create([
            'client_id' => $client->id,
            'event_name' => $name,
            'groom_name' => 'Bima',
            'bride_name' => 'Sari',
            'event_date' => '2027-05-12',
            'start_time' => $start,
            'end_time' => $end,
            'venue' => 'Gedung Melati',
            'venue_address' => 'Jalan Melati',
            'status' => $status,
        ]);
    }

    private function crewData(): array
    {
        return [
            'name' => 'Aruna Crew',
            'email' => 'aruna@example.test',
            'password' => 'Secure-Preview-2026',
            'password_confirmation' => 'Secure-Preview-2026',
            'specialization' => 'Photography',
            'address' => 'Jakarta',
            'contact_information' => '08123456789',
        ];
    }
}

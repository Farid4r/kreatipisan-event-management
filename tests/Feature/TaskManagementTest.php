<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CrewProfile;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_organizer_can_create_edit_monitor_and_delete_only_pending_tasks(): void
    {
        $event = $this->event();
        $assignment = $event->assignments()->create(['crew_profile_id' => $this->crew()->id, 'position' => 'Fotografer']);
        $this->actingAs($this->organizer());

        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Tambah tugas');
        $this->post(route('manage.events.assignments.tasks.store', [$event, $assignment]), [
            'title' => 'Siapkan kamera', 'description' => 'Periksa baterai', 'deadline' => '2027-05-11T17:00',
        ])->assertRedirect();
        $task = $assignment->tasks()->firstOrFail();
        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Siapkan kamera');
        $this->put(route('manage.events.assignments.tasks.update', [$event, $assignment, $task]), [
            'title' => 'Siapkan perlengkapan', 'description' => 'Periksa semua alat', 'deadline' => '2027-05-11T18:00',
        ])->assertRedirect();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Siapkan perlengkapan', 'status' => 'pending']);
        $this->get(route('manage.tasks.index'))->assertOk()->assertSee('Siapkan perlengkapan')->assertSee('Wedding event');

        $this->from(route('manage.events.show', $event))->post(route('manage.events.assignments.tasks.store', [$event, $assignment]), [
            'title' => '', 'deadline' => 'invalid',
        ])->assertSessionHasErrors(['title', 'deadline']);
        $this->delete(route('manage.events.assignments.tasks.destroy', [$event, $assignment, $task]))->assertRedirect();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_crew_sees_and_updates_only_own_tasks_with_valid_statuses(): void
    {
        $event = $this->event();
        $ownCrew = $this->crew('own@example.test');
        $otherCrew = $this->crew('other@example.test');
        $ownTask = $event->assignments()->create(['crew_profile_id' => $ownCrew->id, 'position' => 'Fotografer'])->tasks()->create(['title' => 'Foto akad']);
        $otherTask = $event->assignments()->create(['crew_profile_id' => $otherCrew->id, 'position' => 'Videografer'])->tasks()->create(['title' => 'Video resepsi']);

        $this->actingAs($ownCrew->user)->get(route('crew.tasks.index'))->assertOk()->assertSee('Foto akad')->assertDontSee('Video resepsi');
        $this->patch(route('crew.tasks.update', $ownTask), ['status' => 'in_progress'])->assertRedirect();
        $this->assertSame('in_progress', $ownTask->fresh()->status);
        $this->patch(route('crew.tasks.update', $ownTask), ['status' => 'unknown'])->assertSessionHasErrors('status');
        $this->patch(route('crew.tasks.update', $otherTask), ['status' => 'completed'])->assertNotFound();
        $this->get(route('manage.tasks.index'))->assertForbidden();
    }

    public function test_non_pending_tasks_cannot_be_deleted_and_nested_task_ids_cannot_be_moved(): void
    {
        $event = $this->event();
        $otherEvent = $this->event('Other event');
        $assignment = $event->assignments()->create(['crew_profile_id' => $this->crew()->id, 'position' => 'Fotografer']);
        $otherAssignment = $otherEvent->assignments()->create(['crew_profile_id' => $this->crew('other@example.test')->id, 'position' => 'Videografer']);
        $task = $assignment->tasks()->create(['title' => 'Editing', 'status' => 'in_progress']);
        $foreignTask = $otherAssignment->tasks()->create(['title' => 'Other event task']);
        $this->actingAs($this->organizer());

        $this->delete(route('manage.events.assignments.tasks.destroy', [$event, $assignment, $task]))->assertSessionHasErrors('task');
        $this->put(route('manage.events.assignments.tasks.update', [$event, $assignment, $foreignTask]), ['title' => 'Moved'])->assertNotFound();
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'in_progress']);
    }

    private function organizer(): User
    {
        $user = User::factory()->create();
        $user->assignRole('organizer');

        return $user;
    }

    private function crew(string $email = 'crew@example.test'): CrewProfile
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('crew');

        return CrewProfile::create(['user_id' => $user->id, 'specialization' => 'Photography']);
    }

    private function event(string $name = 'Wedding event'): Event
    {
        $clientUser = User::factory()->create();
        $clientUser->assignRole('client');
        $client = Client::create(['user_id' => $clientUser->id, 'phone' => '08123456789']);

        return Event::create([
            'client_id' => $client->id, 'event_name' => $name, 'groom_name' => 'Bima', 'bride_name' => 'Sari',
            'event_date' => '2027-05-12', 'start_time' => '09:00', 'end_time' => '16:00', 'venue' => 'Gedung Melati',
            'venue_address' => 'Jalan Melati', 'status' => 'confirmed',
        ]);
    }
}

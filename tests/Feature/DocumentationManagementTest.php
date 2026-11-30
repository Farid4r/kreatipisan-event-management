<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CrewProfile;
use App\Models\Documentation;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('local');
    }

    public function test_assigned_crew_uploads_private_photo_for_own_client_gallery(): void
    {
        $client = $this->client();
        $event = $this->event($client, 'Own event');
        $otherClient = $this->client();
        $otherEvent = $this->event($otherClient, 'Other event');
        $crew = $this->crew();
        $event->assignments()->create(['crew_profile_id' => $crew->id, 'position' => 'Fotografer']);

        $response = $this->actingAs($crew->user)->post(route('crew.documentations.store', $event), [
            'title' => 'Akad ceremony',
            'file_type' => 'photo',
            'description' => 'Dokumentasi akad',
            'file' => UploadedFile::fake()->image('akad.jpg'),
        ]);

        $response->assertRedirect(route('crew.documentations.create', $event));
        $documentation = Documentation::firstOrFail();
        $this->assertSame($crew->user_id, $documentation->uploaded_by);
        $this->assertStringStartsWith("documentations/events/{$event->id}/", $documentation->file_path);
        Storage::disk('local')->assertExists($documentation->file_path);
        $this->get(route('crew.documentations.create', $otherEvent))->assertNotFound();

        $this->actingAs($client->user)->get(route('bookings.show', $event))
            ->assertOk()->assertSee('Galeri dokumentasi')->assertSee('Akad ceremony')
            ->assertSee(route('documentations.file', $documentation));
        $this->get(route('documentations.file', $documentation))->assertOk();
        $this->get(route('bookings.show', $otherEvent))->assertNotFound();
    }

    public function test_client_cannot_access_another_clients_documentation_file(): void
    {
        $owner = $this->client();
        $event = $this->event($owner, 'Private event');
        $documentation = $event->documentations()->create([
            'uploaded_by' => $owner->user_id,
            'title' => 'Private photo',
            'file_path' => UploadedFile::fake()->image('private.jpg')->store('documentations/events/'.$event->id, 'local'),
            'file_type' => 'photo',
        ]);

        $this->actingAs($this->client()->user)->get(route('documentations.file', $documentation))->assertForbidden();
        $this->actingAs($this->organizer())->get(route('documentations.file', $documentation))->assertOk();
    }

    public function test_organizer_can_upload_and_delete_documentation_and_uploads_are_validated(): void
    {
        $client = $this->client();
        $event = $this->event($client, 'Management event');
        $organizer = $this->organizer();

        $this->actingAs($organizer)->post(route('manage.events.documentations.store', $event), [
            'title' => 'Highlight video',
            'file_type' => 'video',
            'file' => UploadedFile::fake()->create('highlight.mp4', 100, 'video/mp4'),
        ])->assertRedirect(route('manage.events.show', $event));
        $documentation = Documentation::firstOrFail();
        Storage::disk('local')->assertExists($documentation->file_path);
        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Dokumentasi acara')->assertSee('Highlight video');

        $this->from(route('manage.events.show', $event))->post(route('manage.events.documentations.store', $event), [
            'title' => 'Invalid file',
            'file_type' => 'video',
            'file' => UploadedFile::fake()->image('not-video.jpg'),
        ])->assertSessionHasErrors('file');
        $this->from(route('manage.events.show', $event))->post(route('manage.events.documentations.store', $event), [
            'title' => 'Oversized photo',
            'file_type' => 'photo',
            'file' => UploadedFile::fake()->image('large.jpg')->size(10241),
        ])->assertSessionHasErrors('file');
        $this->from(route('manage.events.show', $event))->post(route('manage.events.documentations.store', $event), [
            'title' => 'Oversized video',
            'file_type' => 'video',
            'file' => UploadedFile::fake()->create('large.mp4', 35841, 'video/mp4'),
        ])->assertSessionHasErrors('file');

        $this->delete(route('manage.events.documentations.destroy', [$event, $documentation]))
            ->assertRedirect()->assertSessionHas('status');
        $this->assertDatabaseMissing('documentations', ['id' => $documentation->id]);
        Storage::disk('local')->assertMissing($documentation->file_path);
    }

    public function test_unassigned_crew_and_client_cannot_upload_or_delete_documentation(): void
    {
        $event = $this->event($this->client(), 'Restricted event');
        $crew = $this->crew();
        $photo = UploadedFile::fake()->image('sample.jpg');

        $this->actingAs($crew->user)->post(route('crew.documentations.store', $event), [
            'title' => 'Unassigned upload', 'file_type' => 'photo', 'file' => $photo,
        ])->assertNotFound();
        $this->post(route('manage.events.documentations.store', $event), [
            'title' => 'EO endpoint upload', 'file_type' => 'photo', 'file' => $photo,
        ])->assertForbidden();
        $this->assertDatabaseCount('documentations', 0);

        $documentation = $event->documentations()->create([
            'uploaded_by' => $crew->user_id,
            'title' => 'Existing',
            'file_path' => $photo->store('documentations/events/'.$event->id, 'local'),
            'file_type' => 'photo',
        ]);
        $this->actingAs($event->client->user)->delete(route('manage.events.documentations.destroy', [$event, $documentation]))->assertForbidden();
        $this->actingAs($crew->user)->delete(route('manage.events.documentations.destroy', [$event, $documentation]))->assertForbidden();
        $this->assertDatabaseHas('documentations', ['id' => $documentation->id]);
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

    private function crew(): CrewProfile
    {
        $user = User::factory()->create();
        $user->assignRole('crew');

        return CrewProfile::create(['user_id' => $user->id, 'specialization' => 'Photography']);
    }

    private function event(Client $client, string $name): Event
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
            'status' => 'confirmed',
        ]);
    }
}

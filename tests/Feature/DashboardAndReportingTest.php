<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\CrewProfile;
use App\Models\Documentation;
use App\Models\Event;
use App\Models\EventSchedule;
use App\Models\PaymentRecord;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardAndReportingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_dashboard_shows_database_totals_status_counts_and_recent_events(): void
    {
        $admin = $this->userWithRole('admin');
        $client = $this->client();
        $crew = $this->crew();
        $service = $this->service();
        $pending = $this->event($client, 'Admin pending', 'pending');
        $pending->services()->attach($service->id, ['agreed_price' => 120000]);
        $this->event($client, 'Admin completed', 'completed');

        $this->actingAs($admin)->get(route('dashboard.admin'))
            ->assertOk()->assertSee('Total pengguna')->assertSee('Total klien')->assertSee('Total acara')
            ->assertSee('Total layanan')->assertSee('Total kru')->assertSee('Statistik acara')
            ->assertSee('Aktivitas acara terbaru')->assertSee('Admin pending')->assertSee('Admin completed');
        $this->assertDatabaseHas('crew_profiles', ['id' => $crew->id]);
    }

    public function test_organizer_dashboard_counts_bookings_task_progress_and_verified_payments(): void
    {
        $organizer = $this->userWithRole('organizer');
        $client = $this->client();
        $pending = $this->event($client, 'New booking', 'pending');
        $confirmed = $this->event($client, 'Future confirmed', 'confirmed');
        EventSchedule::create(['event_id' => $confirmed->id, 'activity_name' => 'Upcoming ceremony', 'start_time' => '09:00', 'end_time' => '10:00', 'sequence' => 1]);
        $ongoing = $this->event($client, 'Current work', 'in_progress');
        $crew = $this->crew();
        $assignment = $ongoing->assignments()->create(['crew_profile_id' => $crew->id, 'position' => 'Fotografer']);
        $assignment->tasks()->createMany([
            ['title' => 'Pending work', 'status' => 'pending'],
            ['title' => 'Finished work', 'status' => 'completed'],
        ]);
        $this->payment($confirmed, $organizer, 350000, 'verified');
        $this->payment($pending, $organizer, 100000, 'pending');

        $this->actingAs($organizer)->get(route('dashboard.organizer'))
            ->assertOk()->assertSee('Pemesanan menunggu')->assertSee('Acara dikonfirmasi')
            ->assertSee('Acara mendatang')->assertSee('Sedang berlangsung')->assertSee('Progres tugas')
            ->assertSee('Ringkasan pembayaran')->assertSee('Rp 350.000')->assertSee('Rp 100.000')
            ->assertSee('New booking')->assertSee('Future confirmed')->assertSee('Current work')
            ->assertSee('Jadwal acara mendatang')->assertSee('Upcoming ceremony');
    }

    public function test_crew_dashboard_limits_assignments_tasks_and_today_rundown_to_that_crew(): void
    {
        $this->travelTo(now()->setDate(2027, 5, 12)->setTime(7, 0));
        $client = $this->client();
        $crew = $this->crew();
        $otherCrew = $this->crew();
        $ownEvent = $this->event($client, 'Crew own event', 'confirmed', '2027-05-12');
        $otherEvent = $this->event($client, 'Other crew event', 'confirmed', '2027-05-12');
        $ownAssignment = $ownEvent->assignments()->create(['crew_profile_id' => $crew->id, 'position' => 'Fotografer']);
        $otherAssignment = $otherEvent->assignments()->create(['crew_profile_id' => $otherCrew->id, 'position' => 'Videografer']);
        $ownAssignment->tasks()->create(['title' => 'Own pending task', 'status' => 'pending']);
        $ownAssignment->tasks()->create(['title' => 'Own active task', 'status' => 'in_progress']);
        $otherAssignment->tasks()->create(['title' => 'Other completed task', 'status' => 'completed']);
        EventSchedule::create(['event_id' => $ownEvent->id, 'activity_name' => 'Akad', 'start_time' => '09:00', 'end_time' => '10:00', 'sequence' => 1]);
        EventSchedule::create(['event_id' => $otherEvent->id, 'activity_name' => 'Private rundown', 'start_time' => '11:00', 'end_time' => '12:00', 'sequence' => 1]);

        $this->actingAs($crew->user)->get(route('dashboard.crew'))
            ->assertOk()->assertSee('Acara ditugaskan')->assertSee('Tugas menunggu')->assertSee('Tugas berlangsung')
            ->assertSee('Rundown hari ini')->assertSee('Crew own event')->assertSee('Akad')->assertSee('Perubahan tugas terbaru')->assertSee('Own pending task')
            ->assertDontSee('Other crew event')->assertDontSee('Private rundown')->assertDontSee('Other completed task');
        $this->travelBack();
    }

    public function test_client_dashboard_shows_only_own_bookings_payments_and_latest_documentation(): void
    {
        Storage::fake('local');
        $client = $this->client();
        $otherClient = $this->client();
        $organizer = $this->userWithRole('organizer');
        $service = $this->service();
        $ownEvent = $this->event($client, 'Client own event', 'confirmed');
        $ownEvent->services()->attach($service->id, ['agreed_price' => 1500000]);
        EventSchedule::create(['event_id' => $ownEvent->id, 'activity_name' => 'Client rundown', 'start_time' => '09:00', 'end_time' => '10:00', 'sequence' => 1]);
        $this->payment($ownEvent, $organizer, 500000, 'verified');
        $otherEvent = $this->event($otherClient, 'Another client event', 'confirmed');
        Documentation::create(['event_id' => $ownEvent->id, 'uploaded_by' => $organizer->id, 'title' => 'Own gallery photo', 'file_path' => 'documentations/own.jpg', 'file_type' => 'photo']);
        Documentation::create(['event_id' => $otherEvent->id, 'uploaded_by' => $organizer->id, 'title' => 'Other client private photo', 'file_path' => 'documentations/other.jpg', 'file_type' => 'photo']);

        $this->actingAs($client->user)->get(route('dashboard.client'))
            ->assertOk()->assertSee('Total pemesanan')->assertSee('Ringkasan pembayaran')
            ->assertSee('Rp 500.000,00')->assertSee('Rp 1.000.000,00')->assertSee('Client own event')
            ->assertSee('Client rundown')->assertSee('Own gallery photo')->assertDontSee('Another client event')->assertDontSee('Other client private photo');
    }

    public function test_reports_filter_event_and_booking_rows_and_calculate_payment_balances(): void
    {
        $organizer = $this->userWithRole('organizer');
        $client = $this->client();
        $otherClient = $this->client();
        $service = $this->service();
        $otherService = Service::create(['name' => 'Other Service', 'slug' => 'other-service', 'base_price' => 400]);
        $matching = $this->event($client, 'Filtered wedding', 'confirmed', '2027-05-12');
        $matching->services()->attach($service->id, ['agreed_price' => 1000]);
        $this->payment($matching, $organizer, 200, 'verified');
        $this->payment($matching, $organizer, 80, 'pending');
        $outsideDate = $this->event($client, 'Outside period', 'confirmed', '2027-08-12');
        $outsideDate->services()->attach($service->id, ['agreed_price' => 600]);
        $wrongClient = $this->event($otherClient, 'Wrong client', 'confirmed', '2027-05-12');
        $wrongClient->services()->attach($otherService->id, ['agreed_price' => 300]);
        $inProgress = $this->event($client, 'Not a booking', 'in_progress', '2027-05-12');
        $inProgress->services()->attach($service->id, ['agreed_price' => 500]);

        $this->actingAs($organizer)->get(route('manage.reports.index', [
            'report' => 'payments', 'date_from' => '2027-05-01', 'date_to' => '2027-05-31',
            'status' => 'confirmed', 'service_id' => $service->id, 'client_id' => $client->id,
        ]))->assertOk()->assertSee('Filtered wedding')->assertDontSee('Outside period')->assertDontSee('Wrong client')
            ->assertSee('Rp 1.000,00')->assertSee('Rp 200,00')->assertSee('Rp 800,00');

        $this->get(route('manage.reports.index', ['report' => 'bookings', 'status' => 'confirmed']))
            ->assertOk()->assertSee('Laporan pemesanan')->assertSee('Filtered wedding')->assertDontSee('Not a booking');
        $this->from(route('manage.reports.index'))->get(route('manage.reports.index', ['date_from' => '2027-06-01', 'date_to' => '2027-05-01']))
            ->assertSessionHasErrors('date_to');
    }

    public function test_only_admin_and_organizer_can_view_reports_and_dashboards_require_matching_role(): void
    {
        $crew = $this->crew();
        $this->actingAs($crew->user)->get(route('manage.reports.index'))->assertForbidden();
        $this->get(route('dashboard.admin'))->assertForbidden();
    }

    public function test_upcoming_dashboards_exclude_events_that_have_already_started_today(): void
    {
        $this->travelTo(now()->setDate(2027, 5, 12)->setTime(10, 0));
        $client = $this->client();
        $organizer = $this->userWithRole('organizer');
        $crew = $this->crew();
        $earlier = $this->event($client, 'Earlier today event', 'confirmed', '2027-05-12');
        $earlier->update(['start_time' => '09:00', 'end_time' => '10:00']);
        $later = $this->event($client, 'Later today event', 'confirmed', '2027-05-12');
        $later->update(['start_time' => '11:00', 'end_time' => '12:00']);
        $earlier->assignments()->create(['crew_profile_id' => $crew->id, 'position' => 'Fotografer']);
        $later->assignments()->create(['crew_profile_id' => $crew->id, 'position' => 'Fotografer']);
        EventSchedule::create(['event_id' => $earlier->id, 'activity_name' => 'Earlier ceremony', 'start_time' => '09:00', 'end_time' => '10:00', 'sequence' => 1]);
        EventSchedule::create(['event_id' => $later->id, 'activity_name' => 'Later ceremony', 'start_time' => '11:00', 'end_time' => '12:00', 'sequence' => 1]);

        $this->actingAs($organizer)->get(route('dashboard.organizer'))
            ->assertOk()->assertSee('<span>Acara mendatang</span><strong>1</strong>', false)
            ->assertSee('Later ceremony')->assertDontSee('Earlier ceremony');
        $this->actingAs($crew->user)->get(route('dashboard.crew'))
            ->assertOk()->assertSee('<span>Penugasan mendatang</span><strong>1</strong>', false);
        $this->actingAs($client->user)->get(route('dashboard.client'))
            ->assertOk()->assertSee('Later today event')->assertDontSee('Earlier today event');
        $this->travelBack();
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function client(): Client
    {
        $user = $this->userWithRole('client');

        return Client::create(['user_id' => $user->id, 'phone' => '08123456789']);
    }

    private function crew(): CrewProfile
    {
        $user = $this->userWithRole('crew');

        return CrewProfile::create(['user_id' => $user->id, 'specialization' => 'Photography']);
    }

    private function service(): Service
    {
        return Service::create(['name' => 'Wedding Service', 'slug' => 'wedding-service', 'base_price' => 500000]);
    }

    private function event(Client $client, string $name, string $status, ?string $date = null): Event
    {
        return Event::create([
            'client_id' => $client->id,
            'event_name' => $name,
            'groom_name' => 'Bima',
            'bride_name' => 'Sari',
            'event_date' => $date ?? now()->addDays(5)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '16:00',
            'venue' => 'Gedung Melati',
            'venue_address' => 'Jalan Melati',
            'status' => $status,
        ]);
    }

    private function payment(Event $event, User $recorder, int $amount, string $status): PaymentRecord
    {
        return $event->paymentRecords()->create([
            'recorded_by' => $recorder->id,
            'amount' => $amount,
            'payment_type' => 'dp',
            'payment_method' => 'cash',
            'payment_date' => now()->toDateString(),
            'status' => $status,
        ]);
    }
}

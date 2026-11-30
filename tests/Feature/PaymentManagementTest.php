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

class PaymentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_organizer_records_edits_verifies_rejects_and_monitors_payments(): void
    {
        [, $client] = $this->client();
        $event = $this->event($client);
        $service = Service::create(['name' => 'Photography', 'slug' => 'photography-payment', 'base_price' => 1234.56, 'is_active' => true]);
        $event->services()->attach($service, ['agreed_price' => 1234.56]);
        $organizer = $this->organizer();
        $this->actingAs($organizer);

        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Catat pembayaran diterima')->assertSee('Rp 1.234,56');
        $this->post(route('manage.events.payments.store', $event), $this->paymentData('100.11'))
            ->assertRedirect()->assertSessionHas('status', 'Pembayaran berhasil dicatat dan menunggu verifikasi.');
        $payment = $event->paymentRecords()->firstOrFail();
        $this->assertDatabaseHas('payment_records', ['id' => $payment->id, 'recorded_by' => $organizer->id, 'status' => 'pending']);
        $this->get(route('manage.events.show', $event))->assertOk()->assertSee('Menunggu verifikasi')->assertSee('Rp 0,00');

        $edited = $this->paymentData('200.22');
        $edited['reference_number'] = 'REF-EDITED';
        $this->put(route('manage.events.payments.update', [$event, $payment]), $edited)->assertRedirect();
        $this->assertDatabaseHas('payment_records', ['id' => $payment->id, 'amount' => '200.22', 'reference_number' => 'REF-EDITED', 'status' => 'pending']);
        $this->patch(route('manage.events.payments.verify', [$event, $payment]))->assertRedirect();
        $this->assertSame('verified', $payment->fresh()->status);
        $this->put(route('manage.events.payments.update', [$event, $payment]), $edited)->assertSessionHasErrors('payment');
        $this->patch(route('manage.events.payments.verify', [$event, $payment]))->assertSessionHasErrors('payment');

        $rejected = $event->paymentRecords()->create($this->paymentData('50.00') + ['recorded_by' => $organizer->id]);
        $this->patch(route('manage.events.payments.reject', [$event, $rejected]))->assertRedirect();
        $this->assertSame('rejected', $rejected->fresh()->status);
        $this->get(route('manage.payments.index'))->assertOk()->assertSee('REF-EDITED')->assertSee('Temporary wedding');

        $event->load(['services', 'paymentRecords']);
        $this->assertSame(123456, $event->serviceTotalCents());
        $this->assertSame(20022, $event->verifiedPaymentTotalCents());
        $this->assertSame(103434, $event->remainingBalanceCents());
    }

    public function test_payment_validation_rejects_non_positive_amounts_and_unknown_enums(): void
    {
        [, $client] = $this->client();
        $event = $this->event($client);
        $this->actingAs($this->organizer());

        foreach (['0', '-1'] as $amount) {
            $this->from(route('manage.events.show', $event))
                ->post(route('manage.events.payments.store', $event), $this->paymentData($amount))
                ->assertSessionHasErrors('amount');
        }
        $data = $this->paymentData('100');
        $data['payment_type'] = 'crypto';
        $this->from(route('manage.events.show', $event))
            ->post(route('manage.events.payments.store', $event), $data)
            ->assertSessionHasErrors('payment_type');
        $this->assertDatabaseCount('payment_records', 0);
    }

    public function test_client_sees_only_own_payment_history_and_cannot_change_payments(): void
    {
        [$clientUser, $client] = $this->client('client-payment@example.test');
        [, $otherClient] = $this->client('other-payment@example.test');
        $ownEvent = $this->event($client, 'Own wedding');
        $otherEvent = $this->event($otherClient, 'Other wedding');
        $organizer = $this->organizer();
        $ownPayment = $ownEvent->paymentRecords()->create($this->paymentData('250') + ['recorded_by' => $organizer->id]);
        $otherPayment = $otherEvent->paymentRecords()->create($this->paymentData('900') + ['recorded_by' => $organizer->id]);

        $this->actingAs($clientUser)->get(route('bookings.show', $ownEvent))
            ->assertOk()->assertSee('Riwayat pembayaran')->assertSee('Rp 250,00')->assertDontSee('Rp 900,00')->assertDontSee('Other wedding');
        $this->patch(route('manage.events.payments.verify', [$ownEvent, $ownPayment]))->assertForbidden();
        $this->actingAs($clientUser)->get(route('manage.payments.index'))->assertForbidden();
        $this->actingAs($organizer)->patch(route('manage.events.payments.verify', [$ownEvent, $otherPayment]))->assertNotFound();
    }

    public function test_booking_detail_does_not_show_payments_without_the_payment_permission(): void
    {
        [$clientUser, $client] = $this->client();
        $event = $this->event($client);
        $organizer = $this->organizer();
        $event->paymentRecords()->create($this->paymentData('250') + ['recorded_by' => $organizer->id]);
        Role::findByName('client')->revokePermissionTo('view own payments');

        $this->actingAs($clientUser)->get(route('bookings.show', $event))
            ->assertOk()->assertDontSee('Riwayat pembayaran')->assertDontSee('Rp 250,00');
    }

    private function organizer(): User
    {
        $user = User::factory()->create();
        $user->assignRole('organizer');

        return $user;
    }

    private function client(string $email = 'client@example.test'): array
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('client');

        return [$user, Client::create(['user_id' => $user->id, 'phone' => '08123456789'])];
    }

    private function event(Client $client, string $name = 'Temporary wedding'): Event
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
            'status' => 'confirmed',
        ]);
    }

    private function paymentData(string $amount): array
    {
        return [
            'amount' => $amount,
            'payment_type' => 'dp',
            'payment_method' => 'bank_transfer',
            'payment_date' => '2027-05-10',
            'reference_number' => 'REF-001',
            'notes' => 'Pembayaran diterima.',
        ];
    }
}

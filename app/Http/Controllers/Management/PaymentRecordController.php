<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PaymentRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentRecordController extends Controller
{
    public function index(): View
    {
        $payments = PaymentRecord::with(['event.client.user', 'recorder'])
            ->latest('payment_date')->latest('id')->paginate(20);

        return view('management.payments.index', compact('payments'));
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validatedPayment($request);
        $event->paymentRecords()->create($data + [
            'recorded_by' => $request->user()->id,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Pembayaran berhasil dicatat dan menunggu verifikasi.');
    }

    public function update(Request $request, Event $event, PaymentRecord $payment): RedirectResponse
    {
        $this->ensureBelongsToEvent($event, $payment);
        $data = $this->validatedPayment($request);

        DB::transaction(function () use ($event, $payment, $data) {
            $lockedPayment = PaymentRecord::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $this->ensureBelongsToEvent($event, $lockedPayment);
            $this->ensurePending($lockedPayment);
            $lockedPayment->update($data);
        });

        return back()->with('status', 'Catatan pembayaran berhasil diperbarui.');
    }

    public function verify(Event $event, PaymentRecord $payment): RedirectResponse
    {
        return $this->changeStatus($event, $payment, 'verified');
    }

    public function reject(Event $event, PaymentRecord $payment): RedirectResponse
    {
        return $this->changeStatus($event, $payment, 'rejected');
    }

    private function validatedPayment(Request $request): array
    {
        return $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999.99', 'decimal:0,2'],
            'payment_type' => ['required', Rule::in(PaymentRecord::TYPES)],
            'payment_method' => ['required', Rule::in(PaymentRecord::METHODS)],
            'payment_date' => ['required', 'date'],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function changeStatus(Event $event, PaymentRecord $payment, string $status): RedirectResponse
    {
        DB::transaction(function () use ($event, $payment, $status) {
            $lockedPayment = PaymentRecord::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $this->ensureBelongsToEvent($event, $lockedPayment);
            $this->ensurePending($lockedPayment);
            $lockedPayment->update(['status' => $status]);
        });

        return back()->with('status', $status === 'verified'
            ? 'Pembayaran berhasil diverifikasi.'
            : 'Pembayaran ditolak. Catatan tetap tersimpan dalam riwayat.');
    }

    private function ensureBelongsToEvent(Event $event, PaymentRecord $payment): void
    {
        abort_unless($payment->event_id === $event->id, 404);
    }

    private function ensurePending(PaymentRecord $payment): void
    {
        if ($payment->status !== 'pending') {
            throw ValidationException::withMessages(['payment' => 'Hanya pembayaran berstatus pending yang dapat diubah atau diproses.']);
        }
    }
}

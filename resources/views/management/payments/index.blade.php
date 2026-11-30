<x-layouts.app title="Pembayaran">
    <p class="form-heading">Keuangan</p><h1 class="page-title">Riwayat pembayaran</h1>
    @if($payments->isEmpty())<section class="surface empty-state"><h2 class="section-title">Belum ada pembayaran</h2><p>Catatan pembayaran akan muncul setelah ditambahkan dari detail acara.</p></section>
    @else
        <div class="surface table-scroll payment-monitor"><table class="management-table"><thead><tr><th>Tanggal</th><th>Acara dan klien</th><th>Jenis</th><th>Metode</th><th>Nominal</th><th>Referensi</th><th>Dicatat oleh</th><th>Status</th></tr></thead><tbody>
            @foreach($payments as $payment)<tr><td>{{ $payment->payment_date->format('d M Y') }}</td><td><a class="management-link" href="{{ route('manage.events.show', $payment->event) }}">{{ $payment->event->event_name }}</a><small>{{ $payment->event->client->user->name }}</small></td><td>{{ ['dp' => 'DP', 'installment' => 'Cicilan', 'final_payment' => 'Pelunasan', 'other' => 'Lainnya'][$payment->payment_type] }}</td><td>{{ ['cash' => 'Tunai', 'bank_transfer' => 'Transfer bank', 'other' => 'Lainnya'][$payment->payment_method] }}</td><td>Rp {{ number_format((float) $payment->amount, 2, ',', '.') }}</td><td>{{ $payment->reference_number ?: '—' }}</td><td>{{ $payment->recorder->name }}</td><td><x-ui.badge :status="['pending' => 'warning', 'verified' => 'success', 'rejected' => 'error'][$payment->status]">{{ ['pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'][$payment->status] }}</x-ui.badge></td></tr>@endforeach
        </tbody></table></div><div class="pagination-links">{{ $payments->links() }}</div>
    @endif
</x-layouts.app>

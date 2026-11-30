<x-layouts.app title="Detail acara">
    <div class="profile-heading"><div><p class="form-heading">Operasional</p><h1 class="page-title">{{ $event->event_name }}</h1></div><x-ui.badge :status="['pending' => 'warning', 'confirmed' => 'success', 'rejected' => 'error', 'in_progress' => 'info', 'completed' => 'success', 'cancelled' => 'neutral'][$event->status]">{{ ucfirst(str_replace('_', ' ', $event->status)) }}</x-ui.badge></div>
    @if($errors->any())<div class="notice notice-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <section class="surface management-detail"><h2 class="section-title">Klien dan acara</h2><dl class="detail-list"><div><dt>Klien</dt><dd><a class="management-link" href="{{ route('manage.clients.show', $event->client) }}">{{ $event->client->user->name }}</a> · {{ $event->client->user->email }}</dd></div><div><dt>Mempelai</dt><dd>{{ $event->groom_name }} &amp; {{ $event->bride_name }}</dd></div><div><dt>Tanggal dan waktu</dt><dd>{{ $event->event_date->format('d M Y') }}, {{ substr($event->start_time, 0, 5) }}–{{ substr($event->end_time, 0, 5) }}</dd></div><div><dt>Lokasi</dt><dd>{{ $event->venue }}<br>{{ $event->venue_address }}</dd></div><div><dt>Catatan</dt><dd>{{ $event->notes ?: 'Tidak ada catatan.' }}</dd></div>@if($event->confirmed_at)<div><dt>Dikonfirmasi oleh</dt><dd>{{ $event->confirmedBy?->name ?? 'Pengguna tidak tersedia' }}, {{ $event->confirmed_at->format('d M Y H:i') }}</dd></div>@endif @if($event->rejection_reason)<div><dt>Alasan penolakan</dt><dd>{{ $event->rejection_reason }}</dd></div>@endif</dl>
        <h2 class="section-title">Layanan dan harga snapshot</h2><div class="snapshot-services">@foreach($event->services as $service)<div><span>{{ $service->name }}</span><strong>Rp {{ number_format((float) $service->pivot->agreed_price, 0, ',', '.') }}</strong></div>@endforeach</div><p class="booking-total">Total snapshot<strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
        @can('view payments')
            <section class="payment-section">
                <h2 class="section-title">Pembayaran</h2>
                <div class="payment-summary"><div><span>Total layanan</span><strong>Rp {{ number_format($event->serviceTotalCents() / 100, 2, ',', '.') }}</strong></div><div><span>Terverifikasi</span><strong>Rp {{ number_format($verifiedPaymentCents / 100, 2, ',', '.') }}</strong></div><div><span>Sisa tagihan</span><strong>Rp {{ number_format($remainingBalanceCents / 100, 2, ',', '.') }}</strong></div></div>
                @if($remainingBalanceCents < 0)<p class="form-heading">Nilai sisa yang minus menunjukkan pembayaran melebihi total layanan.</p>@endif
                @if($event->paymentRecords->isEmpty())<p class="form-heading">Belum ada catatan pembayaran.</p>@else
                    <div class="surface table-scroll payment-history"><table class="management-table"><thead><tr><th>Tanggal</th><th>Jenis</th><th>Metode</th><th>Nominal</th><th>Referensi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
                        @foreach($event->paymentRecords->sortByDesc('payment_date') as $payment)
                            <tr><td>{{ $payment->payment_date->format('d M Y') }}</td><td>{{ ['dp' => 'DP', 'installment' => 'Cicilan', 'final_payment' => 'Pelunasan', 'other' => 'Lainnya'][$payment->payment_type] }}</td><td>{{ ['cash' => 'Tunai', 'bank_transfer' => 'Transfer bank', 'other' => 'Lainnya'][$payment->payment_method] }}</td><td>Rp {{ number_format((float) $payment->amount, 2, ',', '.') }}</td><td>{{ $payment->reference_number ?: '—' }}</td><td><x-ui.badge :status="['pending' => 'warning', 'verified' => 'success', 'rejected' => 'error'][$payment->status]">{{ ['pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'][$payment->status] }}</x-ui.badge></td><td class="payment-actions">
                                @if($payment->status === 'pending')
                                    @can('edit payments')<details class="payment-edit"><summary>Ubah catatan</summary><form method="POST" action="{{ route('manage.events.payments.update', [$event, $payment]) }}">@csrf @method('PUT')@include('management.payments._form-fields', ['payment' => $payment, 'prefix' => 'edit_payment_'.$payment->id])<button class="button button-secondary" type="submit">Simpan perubahan</button></form></details>@endcan
                                    @can('verify payments')<form method="POST" action="{{ route('manage.events.payments.verify', [$event, $payment]) }}">@csrf @method('PATCH')<button class="button" type="submit">Verifikasi</button></form>@endcan
                                    @can('reject payments')<form method="POST" action="{{ route('manage.events.payments.reject', [$event, $payment]) }}">@csrf @method('PATCH')<button class="button button-danger" type="submit">Tolak</button></form>@endcan
                                @else<p class="form-heading">Dicatat oleh {{ $payment->recorder->name }}</p>@endif
                            </td></tr>
                        @endforeach
                    </tbody></table></div>
                @endif
                @can('create payments')<form class="surface schedule-create payment-create" method="POST" action="{{ route('manage.events.payments.store', $event) }}">@csrf<h3>Catat pembayaran diterima</h3>@include('management.payments._form-fields', ['prefix' => 'new_payment'])<button class="button" type="submit">Simpan pembayaran</button></form>@endcan
            </section>
        @endcan
        @can('view documentations')
            <section class="schedule-management">
                <h2 class="section-title">Dokumentasi acara</h2>
                @if($event->documentations->isEmpty())<p class="form-heading">Belum ada dokumentasi.</p>@else
                    <div class="documentation-grid">
                        @foreach($event->documentations as $documentation)
                            <article class="surface documentation-card">
                                <a href="{{ route('documentations.file', $documentation) }}" target="_blank" rel="noopener">
                                    @if($documentation->file_type === 'photo')<img src="{{ route('documentations.file', $documentation) }}" alt="{{ $documentation->title }}">@else<video src="{{ route('documentations.file', $documentation) }}" controls preload="metadata" aria-label="{{ $documentation->title }}"></video>@endif
                                    <strong>{{ $documentation->title }}</strong>
                                </a>
                                <p>{{ $documentation->description ?: 'Tanpa deskripsi.' }}</p>
                                <small>Diunggah oleh {{ $documentation->uploader->name }} · {{ $documentation->created_at->format('d M Y') }}</small>
                                @can('delete documentations')<form method="POST" action="{{ route('manage.events.documentations.destroy', [$event, $documentation]) }}" onsubmit="return confirm('Hapus dokumentasi ini?');">@csrf @method('DELETE')<button class="button button-danger" type="submit">Hapus dokumentasi</button></form>@endcan
                            </article>
                        @endforeach
                    </div>
                @endif
                @can('upload documentations')<form class="surface schedule-create" method="POST" enctype="multipart/form-data" action="{{ route('manage.events.documentations.store', $event) }}">@csrf<h3>Unggah dokumentasi</h3><div class="field"><label class="field-label" for="management_documentation_title">Judul</label><input class="field-input" id="management_documentation_title" name="title" maxlength="255" required></div><div class="field"><label class="field-label" for="management_documentation_type">Jenis file</label><select class="field-input" id="management_documentation_type" name="file_type" required><option value="photo">Foto (JPG, PNG, WebP · maks. 10 MB)</option><option value="video">Video (MP4, MOV · maks. 35 MB)</option></select></div><div class="field"><label class="field-label" for="management_documentation_file">File</label><input class="field-input" id="management_documentation_file" type="file" name="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime" required></div><div class="field"><label class="field-label" for="management_documentation_description">Deskripsi</label><textarea class="field-input field-textarea" id="management_documentation_description" name="description" maxlength="5000"></textarea></div><button class="button" type="submit">Unggah</button></form>@endcan
            </section>
        @endcan
        <section class="schedule-management">
            <h2 class="section-title">Rundown acara</h2>
            @if($event->schedules->isEmpty())
                <p class="form-heading">Rundown belum tersedia.</p>
            @else
                <ol class="event-timeline">
                    @foreach($event->schedules as $schedule)
                        <li>
                            <time>{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</time>
                            <div><h3>{{ $schedule->activity_name }}</h3>@if($schedule->description)<p>{{ $schedule->description }}</p>@endif</div>
                            <span class="timeline-sequence">{{ $schedule->sequence }}</span>
                            @can('edit schedules')
                                <div class="schedule-actions">
                                    <form class="schedule-edit" method="POST" action="{{ route('manage.events.schedules.update', [$event, $schedule]) }}">
                                        @csrf @method('PUT')
                                        <div class="schedule-fields">
                                            <div class="field"><label class="field-label" for="activity_name_{{ $schedule->id }}">Kegiatan</label><input class="field-input" id="activity_name_{{ $schedule->id }}" name="activity_name" value="{{ $schedule->activity_name }}" required></div>
                                            <div class="field"><label class="field-label" for="sequence_{{ $schedule->id }}">Urutan</label><input class="field-input" id="sequence_{{ $schedule->id }}" name="sequence" type="number" min="1" value="{{ $schedule->sequence }}" required></div>
                                            <div class="field"><label class="field-label" for="start_time_{{ $schedule->id }}">Mulai</label><input class="field-input" id="start_time_{{ $schedule->id }}" name="start_time" type="time" value="{{ substr($schedule->start_time, 0, 5) }}" required></div>
                                            <div class="field"><label class="field-label" for="end_time_{{ $schedule->id }}">Selesai</label><input class="field-input" id="end_time_{{ $schedule->id }}" name="end_time" type="time" value="{{ substr($schedule->end_time, 0, 5) }}" required></div>
                                            <div class="field schedule-description"><label class="field-label" for="description_{{ $schedule->id }}">Deskripsi</label><textarea class="field-input field-textarea" id="description_{{ $schedule->id }}" name="description">{{ $schedule->description }}</textarea></div>
                                        </div>
                                        <button class="button button-secondary" type="submit">Simpan perubahan</button>
                                    </form>
                                    @can('delete schedules')
                                        <form method="POST" action="{{ route('manage.events.schedules.destroy', [$event, $schedule]) }}" onsubmit="return confirm('Hapus rundown ini?');">@csrf @method('DELETE')<button class="button button-danger" type="submit">Hapus</button></form>
                                    @endcan
                                </div>
                            @endcan
                        </li>
                    @endforeach
                </ol>
            @endif
            @can('create schedules')
                <form class="surface schedule-create" method="POST" action="{{ route('manage.events.schedules.store', $event) }}">
                    @csrf<h3>Tambah rundown</h3>
                    <div class="schedule-fields">
                        <div class="field"><label class="field-label" for="new_activity_name">Kegiatan</label><input class="field-input" id="new_activity_name" name="activity_name" value="{{ old('activity_name') }}" required></div>
                        <div class="field"><label class="field-label" for="new_sequence">Urutan</label><input class="field-input" id="new_sequence" name="sequence" type="number" min="1" value="{{ old('sequence', ($event->schedules->max('sequence') ?? 0) + 1) }}" required></div>
                        <div class="field"><label class="field-label" for="new_start_time">Mulai</label><input class="field-input" id="new_start_time" name="start_time" type="time" value="{{ old('start_time') }}" required></div>
                        <div class="field"><label class="field-label" for="new_end_time">Selesai</label><input class="field-input" id="new_end_time" name="end_time" type="time" value="{{ old('end_time') }}" required></div>
                        <div class="field schedule-description"><label class="field-label" for="new_description">Deskripsi</label><textarea class="field-input field-textarea" id="new_description" name="description">{{ old('description') }}</textarea></div>
                    </div>
                    <button class="button" type="submit">Tambah rundown</button>
                </form>
            @endcan
        </section>
        @can('view crew')
            <section class="schedule-management">
                <h2 class="section-title">Kru yang ditugaskan</h2>
                @if($event->assignments->isEmpty())
                    <p class="form-heading">Belum ada kru yang ditugaskan.</p>
                @else
                    <div class="surface table-scroll"><table class="management-table"><thead><tr><th>Kru</th><th>Posisi</th><th>Status</th>@can('assign crew')<th>Aksi</th>@endcan</tr></thead><tbody>
                        @foreach($event->assignments as $assignment)
                            <tr><td><a class="management-link" href="{{ route('manage.crew.show', $assignment->crewProfile) }}">{{ $assignment->crewProfile->user->name }}</a><small class="crew-email">{{ $assignment->crewProfile->user->email }}</small></td><td>{{ $assignment->position }}</td><td><x-ui.badge :status="['assigned' => 'warning', 'accepted' => 'success', 'declined' => 'error', 'completed' => 'neutral'][$assignment->status]">{{ ucfirst($assignment->status) }}</x-ui.badge></td>
                                @can('assign crew')<td><form class="assignment-status-form" method="POST" action="{{ route('manage.events.assignments.update', [$event, $assignment]) }}">@csrf @method('PATCH')<label class="sr-only" for="assignment_status_{{ $assignment->id }}">Status penugasan {{ $assignment->crewProfile->user->name }}</label><select class="field-input" name="status" id="assignment_status_{{ $assignment->id }}">@foreach(['assigned', 'accepted', 'declined', 'completed'] as $status)<option value="{{ $status }}" @selected($assignment->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="button button-secondary" type="submit">Simpan</button></form></td>@endcan
                            </tr>
                            <tr><td colspan="4">
                                <h3 class="section-title">Tugas · {{ $assignment->crewProfile->user->name }}</h3>
                                @if($assignment->tasks->isEmpty())<p class="form-heading">Belum ada tugas untuk penugasan ini.</p>@else
                                    <ul class="task-list">@foreach($assignment->tasks as $task)<li class="task-item">
                                        <div><strong>{{ $task->title }}</strong><p>{{ $task->description ?: 'Tanpa deskripsi.' }}</p><small>Deadline: {{ $task->deadline?->format('d M Y H:i') ?? 'Belum ditentukan' }}</small><x-ui.badge :status="['pending' => 'warning', 'in_progress' => 'info', 'completed' => 'success'][$task->status]">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</x-ui.badge></div>
                                        @can('edit tasks')<form class="task-edit-form" method="POST" action="{{ route('manage.events.assignments.tasks.update', [$event, $assignment, $task]) }}">@csrf @method('PUT')
                                            <div class="field"><label class="field-label" for="task_title_{{ $task->id }}">Judul tugas</label><input class="field-input" id="task_title_{{ $task->id }}" name="title" value="{{ $task->title }}" maxlength="255" required></div>
                                            <div class="field"><label class="field-label" for="task_description_{{ $task->id }}">Deskripsi</label><textarea class="field-input field-textarea" id="task_description_{{ $task->id }}" name="description">{{ $task->description }}</textarea></div>
                                            <div class="field"><label class="field-label" for="task_deadline_{{ $task->id }}">Deadline</label><input class="field-input" id="task_deadline_{{ $task->id }}" type="datetime-local" name="deadline" value="{{ $task->deadline?->format('Y-m-d\\TH:i') }}"></div>
                                            <button class="button button-secondary" type="submit">Simpan tugas</button>
                                        </form>@endcan
                                        @can('delete tasks')@if($task->status === 'pending')<form method="POST" action="{{ route('manage.events.assignments.tasks.destroy', [$event, $assignment, $task]) }}" onsubmit="return confirm('Hapus tugas pending ini?');">@csrf @method('DELETE')<button class="button button-danger" type="submit">Hapus</button></form>@endif @endcan
                                    </li>@endforeach</ul>
                                @endif
                                @can('create tasks')<form class="surface schedule-create task-create-form" method="POST" action="{{ route('manage.events.assignments.tasks.store', [$event, $assignment]) }}">@csrf<h4>Tambah tugas</h4>
                                    <div class="field"><label class="field-label" for="new_task_title_{{ $assignment->id }}">Judul tugas</label><input class="field-input" id="new_task_title_{{ $assignment->id }}" name="title" maxlength="255" required></div>
                                    <div class="field"><label class="field-label" for="new_task_description_{{ $assignment->id }}">Deskripsi</label><textarea class="field-input field-textarea" id="new_task_description_{{ $assignment->id }}" name="description"></textarea></div>
                                    <div class="field"><label class="field-label" for="new_task_deadline_{{ $assignment->id }}">Deadline</label><input class="field-input" id="new_task_deadline_{{ $assignment->id }}" type="datetime-local" name="deadline"></div>
                                    <button class="button" type="submit">Tambah tugas</button>
                                </form>@endcan
                            </td></tr>
                        @endforeach
                    </tbody></table></div>
                @endif
                @can('assign crew')
                    @if(in_array($event->status, ['confirmed', 'in_progress'], true))
                        @if($availableCrew->isEmpty())<p class="form-heading crew-empty">Tidak ada kru yang tersedia untuk ditambahkan.</p>
                        @else<form class="surface crew-assignment-form" method="POST" action="{{ route('manage.events.assignments.store', $event) }}">@csrf<h3>Tambah kru ke acara</h3><div class="assignment-fields"><div class="field"><label class="field-label" for="crew_profile_id">Kru</label><select class="field-input" id="crew_profile_id" name="crew_profile_id" required><option value="">Pilih kru</option>@foreach($availableCrew as $crew)<option value="{{ $crew->id }}">{{ $crew->user->name }} · {{ $crew->specialization }}</option>@endforeach</select></div><div class="field"><label class="field-label" for="position">Posisi acara</label><input class="field-input" id="position" name="position" required maxlength="255"></div></div><button class="button" type="submit">Tugaskan kru</button></form>@endif
                    @else<p class="form-heading crew-empty">Kru hanya dapat ditugaskan setelah acara dikonfirmasi.</p>@endif
                @endcan
            </section>
        @endcan
        <div class="form-actions">@can('edit events')<a class="button" href="{{ route('manage.events.edit', $event) }}">Ubah acara</a>@endcan @if($event->status === 'pending' && auth()->user()->can('view bookings'))<a class="button button-secondary" href="{{ route('manage.bookings.show', $event) }}">Tinjau pemesanan</a>@endif <a class="button button-secondary" href="{{ route('manage.events.index') }}">Kembali ke daftar</a></div>
        @if(in_array($event->status, ['confirmed', 'in_progress'], true) && auth()->user()->can('edit events'))
            @php($nextStatuses = $event->status === 'confirmed' ? ['in_progress', 'cancelled'] : ['completed', 'cancelled'])
            <form class="event-transition" method="POST" action="{{ route('manage.events.status', $event) }}">@csrf @method('PATCH')<div class="field"><label class="field-label" for="status">Perubahan status</label><select class="field-input" name="status" id="status">@foreach($nextStatuses as $status)<option value="{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div><button class="button button-secondary" type="submit">Perbarui status</button></form>
        @elseif(in_array($event->status, ['rejected', 'completed', 'cancelled'], true))<p class="form-heading terminal-status">Status ini sudah final.</p>@endif
        @can('delete events') @if($event->status === 'pending' && $event->schedules->isEmpty() && $event->assignments->isEmpty() && $event->paymentRecords->isEmpty() && $event->documentations->isEmpty())<form class="management-delete" method="POST" action="{{ route('manage.events.destroy', $event) }}" onsubmit="return confirm('Hapus pemesanan pending ini beserta pilihan layanannya?');">@csrf @method('DELETE')<button class="button button-danger" type="submit">Hapus pemesanan pending</button></form>@endif @endcan
    </section>
</x-layouts.app>

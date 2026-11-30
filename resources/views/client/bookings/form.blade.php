<x-layouts.app title="Buat pemesanan">
    <p class="form-heading">Permintaan layanan</p><h1 class="page-title">Detail acara</h1>
    <p class="booking-intro">Isi informasi acara dan pilih layanan yang Anda butuhkan. Tim Kreatipisan akan meninjau permintaan ini.</p>
    @if($errors->any())<div class="notice notice-error" role="alert"><p>Periksa kembali informasi berikut:</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @php($oldServices = old('services', $selectedServices))
    @php($checkedServices = is_array($oldServices) ? array_map('intval', $oldServices) : [])
    <form class="surface management-form" method="POST" action="{{ route('bookings.store') }}" x-data="{ selected: @js($checkedServices), prices: @js($services->mapWithKeys(fn ($service) => [$service->id => (float) $service->base_price])) }">
        @csrf
        <x-ui.input name="event_name" label="Nama acara" :value="old('event_name')" required />
        <div class="form-grid"><x-ui.input name="groom_name" label="Nama mempelai pria" :value="old('groom_name')" required /><x-ui.input name="bride_name" label="Nama mempelai wanita" :value="old('bride_name')" required /></div>
        <x-ui.input name="event_date" label="Tanggal acara" type="date" :value="old('event_date')" required />
        <div class="form-grid"><x-ui.input name="start_time" label="Waktu mulai" type="time" :value="old('start_time')" required /><x-ui.input name="end_time" label="Waktu selesai" type="time" :value="old('end_time')" required /></div>
        <x-ui.input name="venue" label="Nama lokasi" :value="old('venue')" required />
        <div class="field"><label class="field-label" for="venue_address">Alamat lokasi<span aria-hidden="true"> *</span><span class="sr-only"> wajib diisi</span></label><textarea class="field-input field-textarea" id="venue_address" name="venue_address" required>{{ old('venue_address') }}</textarea>@error('venue_address')<p class="field-error">{{ $message }}</p>@enderror</div>
        <fieldset class="service-choices"><legend class="field-label">Pilih layanan</legend>
            @if($services->isEmpty())<p class="form-heading">Belum ada layanan aktif yang dapat dipesan.</p>
            @else<div class="service-choice-list">@foreach($services as $service)<label class="service-choice"><input type="checkbox" name="services[]" value="{{ $service->id }}" x-model.number="selected" @checked(in_array($service->id, $checkedServices, true))><span><strong>{{ $service->name }}</strong><small>Rp {{ number_format((float) $service->base_price, 0, ',', '.') }}</small></span></label>@endforeach</div>@endif
            @error('services')<p class="field-error">{{ $message }}</p>@enderror @error('services.*')<p class="field-error">{{ $message }}</p>@enderror
        </fieldset>
        <p class="booking-total" aria-live="polite">Perkiraan total layanan <strong>Rp <span x-text="new Intl.NumberFormat('id-ID').format(selected.reduce((sum, id) => sum + Number(prices[id] ?? 0), 0))"></span></strong></p>
        <div class="field"><label class="field-label" for="notes">Catatan tambahan</label><textarea class="field-input field-textarea" id="notes" name="notes">{{ old('notes') }}</textarea>@error('notes')<p class="field-error">{{ $message }}</p>@enderror</div>
        <p class="form-heading">Harga yang tercatat menjadi acuan pada saat pemesanan. Total akhir akan dikonfirmasi oleh tim Kreatipisan.</p>
        <div class="form-actions"><button class="button" type="submit" @disabled($services->isEmpty())>Kirim permintaan</button><a class="button button-secondary" href="{{ route('services.index') }}">Kembali ke layanan</a></div>
    </form>
</x-layouts.app>

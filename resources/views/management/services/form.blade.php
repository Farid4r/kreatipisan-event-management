<x-layouts.app :title="$service->exists ? 'Ubah layanan' : 'Tambah layanan'">
    <p class="form-heading">Katalog operasional</p><h1 class="page-title">{{ $service->exists ? 'Ubah layanan' : 'Tambah layanan' }}</h1>
    <form class="surface management-form" method="POST" action="{{ $service->exists ? route('manage.services.update', $service) : route('manage.services.store') }}">
        @csrf @if($service->exists) @method('PUT') @endif
        <x-ui.input name="name" label="Nama layanan" :value="$service->name" required />
        <x-ui.input name="slug" label="Slug" :value="$service->slug" required />
        <x-ui.input name="base_price" label="Harga dasar (Rp)" type="number" :value="$service->base_price" min="0" step="0.01" required />
        <div class="field"><label class="field-label" for="description">Deskripsi</label><textarea class="field-input field-textarea" id="description" name="description">{{ old('description', $service->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label class="field-label" for="is_active">Status</label><select class="field-input" id="is_active" name="is_active"><option value="1" @selected((string) old('is_active', (int) ($service->is_active ?? true)) === '1')>Aktif</option><option value="0" @selected((string) old('is_active', (int) ($service->is_active ?? true)) === '0')>Nonaktif</option></select></div>
        <div class="form-actions"><button class="button" type="submit">Simpan layanan</button><a class="button button-secondary" href="{{ $service->exists ? route('manage.services.show', $service) : route('manage.services.index') }}">Batal</a></div>
    </form>
</x-layouts.app>

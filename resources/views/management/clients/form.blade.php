<x-layouts.app :title="$client->exists ? 'Ubah klien' : 'Tambah klien'">
    <p class="form-heading">Data pelanggan</p><h1 class="page-title">{{ $client->exists ? 'Ubah klien' : 'Tambah klien' }}</h1>
    <form class="surface management-form" method="POST" action="{{ $client->exists ? route('manage.clients.update', $client) : route('manage.clients.store') }}">
        @csrf @if($client->exists) @method('PUT') @endif
        <x-ui.input name="name" label="Nama klien" :value="$client->user->name ?? $user->name ?? ''" required />
        <x-ui.input name="email" label="Email" type="email" :value="$client->user->email ?? $user->email ?? ''" autocomplete="email" required />
        <x-ui.input name="phone" label="Nomor telepon" :value="$client->phone" required />
        @unless($client->exists)<x-ui.input name="password" label="Password awal" type="password" autocomplete="new-password" required /><x-ui.input name="password_confirmation" label="Konfirmasi password" type="password" autocomplete="new-password" required />@endunless
        <div class="field"><label class="field-label" for="address">Alamat</label><textarea class="field-input field-textarea" id="address" name="address">{{ old('address', $client->address) }}</textarea>@error('address')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label class="field-label" for="notes">Catatan internal</label><textarea class="field-input field-textarea" id="notes" name="notes">{{ old('notes', $client->notes) }}</textarea>@error('notes')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="form-actions"><button class="button" type="submit">Simpan klien</button><a class="button button-secondary" href="{{ $client->exists ? route('manage.clients.show', $client) : route('manage.clients.index') }}">Batal</a></div>
    </form>
</x-layouts.app>

<x-layouts.app :title="$crewProfile->exists ? 'Ubah kru' : 'Tambah kru'">
    <p class="form-heading">Tim Kreatipisan</p><h1 class="page-title">{{ $crewProfile->exists ? 'Ubah kru' : 'Tambah kru' }}</h1>
    @if($errors->any())<div class="notice notice-error" role="alert"><p>Periksa kembali informasi berikut:</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form class="surface management-form" method="POST" action="{{ $crewProfile->exists ? route('manage.crew.update', $crewProfile) : route('manage.crew.store') }}">
        @csrf @if($crewProfile->exists) @method('PUT') @endif
        <x-ui.input name="name" label="Nama kru" :value="old('name', $user->name)" required />
        <x-ui.input name="email" label="Email akun" type="email" :value="old('email', $user->email)" autocomplete="email" required />
        @unless($crewProfile->exists)<x-ui.input name="password" label="Password awal" type="password" autocomplete="new-password" required /><x-ui.input name="password_confirmation" label="Konfirmasi password" type="password" autocomplete="new-password" required />@endunless
        <x-ui.input name="specialization" label="Spesialisasi" :value="old('specialization', $crewProfile->specialization)" required />
        <div class="field"><label class="field-label" for="contact_information">Telepon atau kontak</label><input class="field-input" id="contact_information" name="contact_information" value="{{ old('contact_information', $crewProfile->contact_information) }}">@error('contact_information')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label class="field-label" for="address">Alamat</label><textarea class="field-input field-textarea" id="address" name="address">{{ old('address', $crewProfile->address) }}</textarea>@error('address')<p class="field-error">{{ $message }}</p>@enderror</div>
        <p class="form-heading">Akun kru dibuat bersama profilnya. Password awal disampaikan kepada kru oleh pengelola.</p>
        <div class="form-actions"><button class="button" type="submit">Simpan kru</button><a class="button button-secondary" href="{{ $crewProfile->exists ? route('manage.crew.show', $crewProfile) : route('manage.crew.index') }}">Batal</a></div>
    </form>
</x-layouts.app>

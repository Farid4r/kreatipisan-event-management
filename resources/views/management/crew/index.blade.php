<x-layouts.app title="Kru">
    <div class="profile-heading"><div><p class="form-heading">Tim Kreatipisan</p><h1 class="page-title">Kru</h1></div>@can('create crew')<a class="button" href="{{ route('manage.crew.create') }}">Tambah kru</a>@endcan</div>
    <form class="management-filters crew-filters" method="GET" action="{{ route('manage.crew.index') }}">
        <x-ui.input name="search" label="Cari kru" :value="request('search')" placeholder="Nama, email, atau kontak" />
        <div class="field"><label class="field-label" for="specialization">Spesialisasi</label><select class="field-input" name="specialization" id="specialization"><option value="">Semua spesialisasi</option>@foreach($specializations as $specialization)<option value="{{ $specialization }}" @selected(request('specialization') === $specialization)>{{ $specialization }}</option>@endforeach</select></div>
        <button class="button button-secondary" type="submit">Terapkan</button>
    </form>
    @if($crew->isEmpty())<section class="surface empty-state"><h2 class="section-title">Belum ada data kru</h2><p>Profil kru yang ditambahkan akan tampil di sini.</p></section>
    @else<div class="surface table-scroll"><table class="management-table"><thead><tr><th>Nama</th><th>Email</th><th>Spesialisasi</th><th>Kontak</th><th><span class="sr-only">Aksi</span></th></tr></thead><tbody>@foreach($crew as $member)<tr><td><a class="management-link" href="{{ route('manage.crew.show', $member) }}">{{ $member->user->name }}</a></td><td>{{ $member->user->email }}</td><td>{{ $member->specialization }}</td><td>{{ $member->contact_information ?: '—' }}</td><td><a class="text-link" href="{{ route('manage.crew.show', $member) }}">Detail</a></td></tr>@endforeach</tbody></table></div><div class="pagination-links">{{ $crew->links() }}</div>@endif
</x-layouts.app>

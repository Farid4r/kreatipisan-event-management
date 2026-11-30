<x-layouts.app title="Unggah dokumentasi">
    <p class="form-heading">Ruang kerja kru · {{ $event->event_name }}</p>
    <h1 class="page-title">Unggah dokumentasi</h1>
    @if($errors->any())<div class="notice notice-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form class="surface form-card" method="POST" enctype="multipart/form-data" action="{{ route('crew.documentations.store', $event) }}">
        @csrf
        <div class="field"><label class="field-label" for="documentation_title">Judul</label><input class="field-input" id="documentation_title" name="title" value="{{ old('title') }}" maxlength="255" required></div>
        <div class="field"><label class="field-label" for="documentation_type">Jenis file</label><select class="field-input" id="documentation_type" name="file_type" required><option value="photo" @selected(old('file_type', 'photo') === 'photo')>Foto (JPG, PNG, WebP · maks. 10 MB)</option><option value="video" @selected(old('file_type') === 'video')>Video (MP4, MOV · maks. 35 MB)</option></select></div>
        <div class="field"><label class="field-label" for="documentation_file">File</label><input class="field-input" id="documentation_file" type="file" name="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime" required></div>
        <div class="field"><label class="field-label" for="documentation_description">Deskripsi</label><textarea class="field-input field-textarea" id="documentation_description" name="description" maxlength="5000">{{ old('description') }}</textarea></div>
        <div class="form-actions"><button class="button" type="submit">Unggah file</button><a class="button button-secondary" href="{{ route('crew.schedule.index') }}">Kembali ke penugasan</a></div>
    </form>
</x-layouts.app>

@props(['id', 'title'])

<dialog id="{{ $id }}" class="modal" aria-labelledby="{{ $id }}-title">
    <header class="modal-header">
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        <form method="dialog"><button class="button button-secondary" aria-label="Tutup dialog">Tutup</button></form>
    </header>
    {{ $slot }}
</dialog>

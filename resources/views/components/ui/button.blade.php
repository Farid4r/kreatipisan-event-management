@props(['variant' => 'primary', 'type' => 'button'])

<button type="{{ $type }}" {{ $attributes->class(['button', 'button-secondary' => $variant === 'secondary', 'button-danger' => $variant === 'danger']) }}>
    {{ $slot }}
</button>

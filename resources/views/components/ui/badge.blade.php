@props(['status' => 'success'])

<span {{ $attributes->class(['status-badge', 'status-warning' => $status === 'warning', 'status-error' => $status === 'error', 'status-success' => $status === 'success']) }}>{{ $slot }}</span>

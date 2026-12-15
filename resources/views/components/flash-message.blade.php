
@props([
    'type' => 'success',
    'message' => null,
])

@php
    $message = $message
        ?? session($type)
        ?? session('status');

    $types = ['success', 'error', 'warning', 'info'];
    $type = in_array($type, $types) ? $type : 'info';
@endphp

@if ($message)
    <div class="flash-message flash-{{ $type }}" role="alert">
        {{ $message }}
    </div>
@endif

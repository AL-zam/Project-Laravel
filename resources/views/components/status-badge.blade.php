
@props([
    'status' => 'aktif',
])

@php
    $status = strtolower($status);

    $classes = [
        'aktif' => 'badge-active',
        'active' => 'badge-active',
        'nonaktif' => 'badge-inactive',
        'inactive' => 'badge-inactive',
        'pending' => 'badge-pending',
        'menunggu' => 'badge-pending',
        'ditolak' => 'badge-rejected',
        'rejected' => 'badge-rejected',
    ];

    $class = $classes[$status] ?? 'badge-default';
@endphp

<span class="status-badge {{ $class }}">
    {{ ucfirst($status) }}
</span>

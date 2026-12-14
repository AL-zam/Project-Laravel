@props([
    'status' => 'AKTIF',
])

@php
    $normalized = is_bool($status)
        ? ($status ? 'AKTIF' : 'NONAKTIF')
        : strtoupper(trim((string) $status));

    $isActive = in_array($normalized, ['AKTIF', 'ACTIVE', '1', 'TRUE'], true);
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ' .
        ($isActive
            ? 'bg-emerald-100 text-emerald-800 ring-1 ring-inset ring-emerald-600/20'
            : 'bg-slate-200 text-slate-700 ring-1 ring-inset ring-slate-500/20'),
]) }}>
    {{ $isActive ? 'Aktif' : 'Nonaktif' }}
</span>

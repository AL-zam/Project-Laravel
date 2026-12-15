
@props([
    'status' => 'tersedia',
])

@php
    $status = strtolower($status);

    $classes = [
        'tersedia' => 'stock-available',
        'menipis' => 'stock-low',
        'habis' => 'stock-empty',
    ];

    $labels = [
        'tersedia' => 'Tersedia',
        'menipis' => 'Menipis',
        'habis' => 'Habis',
    ];

    $class = $classes[$status] ?? 'stock-unknown';
    $label = $labels[$status] ?? ucfirst($status);
@endphp

<span class="stock-status {{ $class }}">
    {{ $label }}
</span>

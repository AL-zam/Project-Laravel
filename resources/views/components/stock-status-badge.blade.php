{{-- Bisa diisi :status langsung, atau dihitung otomatis dari :quantity dan :min-stock (aturan SRS 6.2). --}}
@props([
    'status' => null,
    'quantity' => null,
    'minStock' => null,
])

@php
    if ($status !== null) {
        $resolved = strtoupper(trim((string) $status));
    } elseif ($quantity !== null) {
        $qty = (float) $quantity;
        $min = $minStock !== null ? (float) $minStock : 0.0;

        if ($qty <= 0) {
            $resolved = 'HABIS';
        } elseif ($min > 0 && $qty <= $min) {
            $resolved = 'MENIPIS';
        } else {
            $resolved = 'NORMAL';
        }
    } else {
        $resolved = 'NORMAL';
    }

    $styles = [
        'NORMAL'  => ['label' => 'Normal',  'class' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20'],
        'MENIPIS' => ['label' => 'Menipis', 'class' => 'bg-amber-100 text-amber-800 ring-amber-600/20'],
        'HABIS'   => ['label' => 'Habis',   'class' => 'bg-rose-100 text-rose-800 ring-rose-600/20'],
    ];

    $badge = $styles[$resolved] ?? $styles['NORMAL'];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset ' . $badge['class'],
]) }}>
    {{ $badge['label'] }}
</span>

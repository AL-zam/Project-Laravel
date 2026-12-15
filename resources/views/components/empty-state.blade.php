
@props([
    'title' => 'Belum ada data',
    'description' => 'Data belum tersedia.',
    'actionUrl' => null,
    'actionText' => 'Tambah Data',
])

<div class="empty-state">
    <div class="empty-state-icon">—</div>

    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>

    @if ($actionUrl)
        <a href="{{ $actionUrl }}" class="button button-primary">
            {{ $actionText }}
        </a>
    @endif
</div>

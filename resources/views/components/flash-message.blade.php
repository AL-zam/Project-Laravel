@php
    $alerts = [
        'success' => [
            'bg' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
            'label' => 'Berhasil',
        ],
        'error' => [
            'bg' => 'bg-rose-50 border-rose-200 text-rose-800',
            'label' => 'Gagal',
        ],
        'warning' => [
            'bg' => 'bg-amber-50 border-amber-200 text-amber-800',
            'label' => 'Peringatan',
        ],
        'info' => [
            'bg' => 'bg-sky-50 border-sky-200 text-sky-800',
            'label' => 'Informasi',
        ],
    ];
@endphp

@foreach ($alerts as $key => $style)
    @if (session()->has($key))
        <div role="alert"
             class="mb-4 flex items-start justify-between gap-3 rounded-lg border px-4 py-3 text-sm {{ $style['bg'] }}">
            <div>
                <strong class="font-semibold">{{ $style['label'] }}:</strong>
                <span>{{ session($key) }}</span>
            </div>
            <button type="button"
                    onclick="this.parentElement.remove()"
                    aria-label="Tutup notifikasi"
                    class="text-current opacity-70 hover:opacity-100 font-bold leading-none">
                &times;
            </button>
        </div>
    @endif
@endforeach

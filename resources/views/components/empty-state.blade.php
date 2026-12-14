@props([
    'title' => 'Data belum tersedia',
    'description' => 'Belum ada data yang sesuai dengan pencarian atau filter yang dipilih.',
])

<div {{ $attributes->merge([
    'class' => 'flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-6 py-10 text-center',
]) }}>
    <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-slate-200/80 text-slate-500 text-lg font-bold">
        &mdash;
    </div>
    <h3 class="text-sm font-semibold text-slate-800">{{ $title }}</h3>
    <p class="mt-1 max-w-md text-xs text-slate-500">{{ $description }}</p>

    @if (trim($slot) !== '')
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>

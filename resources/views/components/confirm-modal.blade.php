{{-- Pemicu modal: onclick="document.getElementById('id-modal').showModal()" --}}
@props([
    'id',
    'title' => 'Konfirmasi Aksi',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'action' => '#',
    'method' => 'POST',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
])

@php
    $upperMethod = strtoupper($method);
@endphp

<dialog id="{{ $id }}"
        class="m-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-0 shadow-xl backdrop:bg-slate-900/50">
    <div class="p-6">
        <h3 class="text-base font-semibold text-slate-900">{{ $title }}</h3>
        <p class="mt-2 text-sm text-slate-600">{{ $message }}</p>

        @if (trim($slot) !== '')
            <div class="mt-3 text-sm text-slate-700">
                {{ $slot }}
            </div>
        @endif

        <div class="mt-6 flex items-center justify-end gap-2">
            <button type="button"
                    onclick="document.getElementById('{{ $id }}').close()"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                {{ $cancelText }}
            </button>

            <form method="POST" action="{{ $action }}" class="inline">
                @csrf
                @if (! in_array($upperMethod, ['GET', 'POST'], true))
                    @method($upperMethod)
                @endif
                <button type="submit"
                        class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                    {{ $confirmText }}
                </button>
            </form>
        </div>
    </div>
</dialog>

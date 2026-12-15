
@props([
    'id' => 'confirm-modal',
    'title' => 'Konfirmasi',
    'message' => 'Apakah kamu yakin ingin melanjutkan?',
    'action' => '#',
    'method' => 'POST',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
])

<dialog id="{{ $id }}" class="confirm-modal">
    <div class="confirm-modal-content">
        <h3>{{ $title }}</h3>
        <p>{{ $message }}</p>

        <div class="confirm-modal-actions">
            <form method="dialog">
                <button type="submit" class="button button-secondary">
                    {{ $cancelText }}
                </button>
            </form>

            <form action="{{ $action }}" method="POST">
                @csrf

                @if (strtoupper($method) !== 'POST')
                    @method($method)
                @endif

                <button type="submit" class="button button-primary">
                    {{ $confirmText }}
                </button>
            </form>
        </div>
    </div>
</dialog>

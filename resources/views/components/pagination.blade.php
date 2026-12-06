
@props([
    'paginator',
])

@if ($paginator && $paginator->hasPages())
    <div class="pagination-wrapper">
        {{ $paginator->onEachSide(1)->links() }}
    </div>
@endif

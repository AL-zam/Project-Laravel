@props([
    'paginator',
])

@if (isset($paginator) && method_exists($paginator, 'hasPages') && $paginator->hasPages())
    <div class="mt-4 flex flex-col items-center justify-between gap-3 border-t border-slate-200 pt-4 text-xs text-slate-600 sm:flex-row">
        <div>
            Menampilkan
            <span class="font-semibold text-slate-800">{{ $paginator->firstItem() ?? 0 }}</span>
            sampai
            <span class="font-semibold text-slate-800">{{ $paginator->lastItem() ?? 0 }}</span>
            dari
            <span class="font-semibold text-slate-800">{{ $paginator->total() }}</span>
            data
        </div>
        <div>
            {{ $paginator->withQueryString()->links() }}
        </div>
    </div>
@endif

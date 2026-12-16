<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Enums\StockTransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Inventory\StoreOpeningStockRequest;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Warehouse;
use App\Services\Inventory\OpeningStockService;
use App\Support\SubmissionToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpeningStockController extends Controller
{
    public function __construct(
        private readonly OpeningStockService $openingStockService,
    ) {}

    public function index(Request $request): View
    {
        $warehouseId = $request->integer('warehouse_id') ?: null;
        $search = trim((string) $request->query('search', ''));

        $openings = StockTransaction::query()
            ->with(['item.unit', 'warehouse', 'user'])
            ->where('type', StockTransactionType::OPENING->value)
            ->when($warehouseId !== null, fn ($query) => $query->where('warehouse_id', $warehouseId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('reference_code', 'like', "%{$search}%")
                        ->orWhereHas('item', fn ($iq) => $iq->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        $warehouses = Warehouse::query()
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('client.inventory.opening.index', [
            'openings' => $openings,
            'warehouses' => $warehouses,
            'filters' => [
                'warehouse_id' => $warehouseId,
                'search' => $search,
            ],
        ]);
    }

    public function create(): View
    {
        $items = Item::query()
            ->where('status', 'Aktif')
            ->with('unit')
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'unit_id']);

        $warehouses = Warehouse::query()
            ->where('status', 'Aktif')
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('client.inventory.opening.create', [
            'items' => $items,
            'warehouses' => $warehouses,
            'submissionToken' => SubmissionToken::issue('opening'),
        ]);
    }

    public function store(StoreOpeningStockRequest $request): RedirectResponse
    {
        if (! SubmissionToken::consume('opening', $request->input('submission_token'))) {
            return redirect()
                ->route('client.inventory.opening.index')
                ->with('error', 'Permintaan duplikat terdeteksi. Stok awal sudah diproses sebelumnya.');
        }

        $transaction = $this->openingStockService->record($request->user(), $request->validated());

        return redirect()
            ->route('client.inventory.opening.index')
            ->with('success', "Stok awal berhasil dicatat dengan referensi {$transaction->reference_code}.");
    }
}
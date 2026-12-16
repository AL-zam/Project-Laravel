<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Enums\StockTransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Inventory\StoreStockAdjustmentRequest;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Warehouse;
use App\Services\Inventory\StockAdjustmentService;
use App\Support\SubmissionToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function __construct(
        private readonly StockAdjustmentService $adjustmentService,
    ) {}

    public function index(Request $request): View
    {
        $warehouseId = $request->integer('warehouse_id') ?: null;
        $search = trim((string) $request->query('search', ''));

        $adjustments = StockTransaction::query()
            ->with(['item.unit', 'warehouse', 'user'])
            ->where('type', StockTransactionType::ADJUSTMENT->value)
            ->when($warehouseId !== null, fn ($query) => $query->where('warehouse_id', $warehouseId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('reference_code', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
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

        return view('client.inventory.adjustments.index', [
            'adjustments' => $adjustments,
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

        return view('client.inventory.adjustments.create', [
            'items' => $items,
            'warehouses' => $warehouses,
            'submissionToken' => SubmissionToken::issue('adjustment'),
        ]);
    }

    public function store(StoreStockAdjustmentRequest $request): RedirectResponse
    {
        if (! SubmissionToken::consume('adjustment', $request->input('submission_token'))) {
            return redirect()
                ->route('client.inventory.adjustments.index')
                ->with('error', 'Permintaan duplikat terdeteksi. Penyesuaian stok sudah diproses.');
        }

        $transaction = $this->adjustmentService->adjust($request->user(), $request->validated());

        return redirect()
            ->route('client.inventory.adjustments.show', $transaction)
            ->with('success', "Penyesuaian stok berhasil dicatat dengan referensi {$transaction->reference_code}.");
    }

    public function show(StockTransaction $transaction): View
    {
        abort_if($transaction->type !== StockTransactionType::ADJUSTMENT->value, 404);

        $transaction->load(['item.unit', 'warehouse', 'user']);

        return view('client.inventory.adjustments.show', [
            'transaction' => $transaction,
        ]);
    }
}
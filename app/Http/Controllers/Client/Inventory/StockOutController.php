<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Enums\StockTransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Inventory\StoreStockOutRequest;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Warehouse;
use App\Services\Inventory\StockMovementService;
use App\Support\SubmissionToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOutController extends Controller
{
    public function __construct(
        private readonly StockMovementService $movementService,
    ) {}

    public function index(Request $request): View
    {
        $warehouseId = $request->integer('warehouse_id') ?: null;
        $search = trim((string) $request->query('search', ''));

        $transactions = StockTransaction::query()
            ->with(['item.unit', 'warehouse', 'user'])
            ->where('type', StockTransactionType::OUT->value)
            ->when($warehouseId !== null, fn ($query) => $query->where('warehouse_id', $warehouseId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('reference_code', 'like', "%{$search}%")
                        ->orWhere('destination', 'like', "%{$search}%")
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

        return view('client.inventory.stock-out.index', [
            'transactions' => $transactions,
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

        return view('client.inventory.stock-out.create', [
            'items' => $items,
            'warehouses' => $warehouses,
            'submissionToken' => SubmissionToken::issue('stock_out'),
        ]);
    }

    public function store(StoreStockOutRequest $request): RedirectResponse
    {
        if (! SubmissionToken::consume('stock_out', $request->input('submission_token'))) {
            return redirect()
                ->route('client.inventory.stock-out.index')
                ->with('error', 'Permintaan duplikat terdeteksi. Transaksi barang keluar sudah diproses.');
        }

        $data = $request->validated();

        $transaction = $this->movementService->record(
            $request->user(),
            StockTransactionType::OUT,
            (int) $data['item_id'],
            (int) $data['warehouse_id'],
            (float) $data['quantity'],
            [
                'occurred_at' => $data['occurred_at'],
                'destination' => $data['destination'],
                'purpose' => $data['purpose'],
                'note' => $data['note'] ?? null,
            ],
        );

        return redirect()
            ->route('client.inventory.stock-out.show', $transaction)
            ->with('success', "Barang keluar berhasil dicatat dengan referensi {$transaction->reference_code}.");
    }

    public function show(StockTransaction $transaction): View
    {
        abort_if($transaction->type !== StockTransactionType::OUT->value, 404);

        $transaction->load(['item.unit', 'warehouse', 'user']);

        return view('client.inventory.stock-out.show', [
            'transaction' => $transaction,
        ]);
    }
}
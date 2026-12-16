<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Enums\StockTransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Inventory\StoreStockTransferRequest;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Warehouse;
use App\Services\Inventory\StockTransferService;
use App\Support\SubmissionToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockTransferController extends Controller
{
    public function __construct(
        private readonly StockTransferService $transferService,
    ) {}

    public function index(Request $request): View
    {
        $warehouseId = $request->integer('warehouse_id') ?: null;
        $search = trim((string) $request->query('search', ''));

        $transfers = StockTransaction::query()
            ->with(['item.unit', 'warehouse', 'user'])
            ->where('type', StockTransactionType::TRANSFER_OUT->value)
            ->when($warehouseId !== null, fn ($query) => $query->where('warehouse_id', $warehouseId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('reference_code', 'like', "%{$search}%")
                        ->orWhere('source', 'like', "%{$search}%")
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

        return view('client.inventory.transfers.index', [
            'transfers' => $transfers,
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

        return view('client.inventory.transfers.create', [
            'items' => $items,
            'warehouses' => $warehouses,
            'submissionToken' => SubmissionToken::issue('transfer'),
        ]);
    }

    public function store(StoreStockTransferRequest $request): RedirectResponse
    {
        if (! SubmissionToken::consume('transfer', $request->input('submission_token'))) {
            return redirect()
                ->route('client.inventory.transfers.index')
                ->with('error', 'Permintaan duplikat terdeteksi. Transfer barang sudah diproses.');
        }

        $result = $this->transferService->transfer($request->user(), $request->validated());

        return redirect()
            ->route('client.inventory.transfers.show', $result['out'])
            ->with('success', "Transfer antar-gudang berhasil dicatat dengan referensi {$result['reference_code']}.");
    }

    public function show(StockTransaction $transaction): View
    {
        abort_if(
            ! in_array($transaction->type, [
                StockTransactionType::TRANSFER_OUT->value,
                StockTransactionType::TRANSFER_IN->value,
            ], true),
            404,
        );

        $pair = StockTransaction::query()
            ->with(['item.unit', 'warehouse', 'user'])
            ->where('reference_code', $transaction->reference_code)
            ->get()
            ->keyBy('type');

        return view('client.inventory.transfers.show', [
            'referenceCode' => $transaction->reference_code,
            'outTransaction' => $pair->get(StockTransactionType::TRANSFER_OUT->value),
            'inTransaction' => $pair->get(StockTransactionType::TRANSFER_IN->value),
        ]);
    }
}
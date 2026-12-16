<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockBalanceController extends Controller
{
    public function index(Request $request): View
    {
        $warehouseId = $request->integer('warehouse_id') ?: null;
        $search = trim((string) $request->query('search', ''));
        $stockStatus = trim((string) $request->query('stock_status', ''));

        $baseQuery = StockBalance::query()
            ->with(['item.category', 'item.unit', 'warehouse'])
            ->when($warehouseId !== null, fn ($query) => $query->where('warehouse_id', $warehouseId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('item', function ($itemQuery) use ($search): void {
                    $itemQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when($stockStatus !== '', function ($query) use ($stockStatus): void {
                if ($stockStatus === 'habis') {
                    $query->where('quantity', '<=', 0);
                } elseif ($stockStatus === 'menipis') {
                    $query->where('quantity', '>', 0)
                        ->whereHas('item', fn ($itemQuery) => $itemQuery->whereColumn('tb_stock_balances.quantity', '<=', 'tb_items.min_stock'));
                } elseif ($stockStatus === 'tersedia') {
                    $query->where('quantity', '>', 0)
                        ->whereHas('item', fn ($itemQuery) => $itemQuery->whereColumn('tb_stock_balances.quantity', '>', 'tb_items.min_stock'));
                }
            });

        $summarySource = (clone $baseQuery)->get();
        $summary = [
            'total_rows' => $summarySource->count(),
            'total_quantity' => round((float) $summarySource->sum('quantity'), 2),
            'low_stock' => $summarySource->filter(fn (StockBalance $b): bool => (float) $b->quantity > 0 && (float) $b->quantity <= (float) ($b->item?->min_stock ?? 0))->count(),
            'out_of_stock' => $summarySource->filter(fn (StockBalance $b): bool => (float) $b->quantity <= 0)->count(),
        ];

        $balances = $baseQuery
            ->orderByDesc('updated_at')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        $warehouses = Warehouse::query()
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'status']);

        return view('client.inventory.balances.index', [
            'balances' => $balances,
            'warehouses' => $warehouses,
            'summary' => $summary,
            'filters' => [
                'warehouse_id' => $warehouseId,
                'search' => $search,
                'stock_status' => $stockStatus,
            ],
        ]);
    }

    public function byWarehouse(Request $request, Warehouse $warehouse): View
    {
        $search = trim((string) $request->query('search', ''));

        $balances = StockBalance::query()
            ->with(['item.category', 'item.unit'])
            ->where('warehouse_id', $warehouse->id)
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('item', function ($itemQuery) use ($search): void {
                    $itemQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('item_id')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        return view('client.inventory.balances.by-warehouse', [
            'warehouse' => $warehouse,
            'balances' => $balances,
            'search' => $search,
        ]);
    }

    public function byItem(Item $item): View
    {
        $item->load(['category', 'brand', 'unit']);

        $balances = StockBalance::query()
            ->with('warehouse')
            ->where('item_id', $item->id)
            ->orderBy('warehouse_id')
            ->get();

        $totalStock = round((float) $balances->sum('quantity'), 2);

        return view('client.inventory.balances.by-item', [
            'item' => $item,
            'balances' => $balances,
            'totalStock' => $totalStock,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Client\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Master\StoreItemRequest;
use App\Http\Requests\Client\Master\UpdateItemRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = (string) $request->query('category_id', '');
        $brandId = (string) $request->query('brand_id', '');
        $status = trim((string) $request->query('status', ''));
        $warehouseId = (string) $request->query('warehouse_id', '');
        $stockCondition = trim((string) $request->query('stock_condition', ''));

        $stockSubquery = DB::table('tb_stock_balances')
            ->selectRaw('COALESCE(SUM(quantity), 0)')
            ->whereColumn('tb_stock_balances.item_id', 'tb_items.id')
            ->whereColumn('tb_stock_balances.client_id', 'tb_items.client_id')
            ->when($warehouseId !== '', fn ($q) => $q->where('tb_stock_balances.warehouse_id', (int) $warehouseId));

        $items = Item::query()
            ->select('tb_items.*')
            ->selectSub($stockSubquery, 'total_stock')
            ->with(['category', 'brand', 'unit'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('tb_items.code', 'like', "%{$search}%")
                        ->orWhere('tb_items.name', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== '', fn ($q) => $q->where('tb_items.category_id', (int) $categoryId))
            ->when($brandId !== '', fn ($q) => $q->where('tb_items.brand_id', (int) $brandId))
            ->when(in_array($status, ['Aktif', 'Nonaktif'], true), fn ($q) => $q->where('tb_items.status', $status))
            ->when($warehouseId !== '', function ($query) use ($warehouseId): void {
                $query->whereHas('stockBalances', fn ($b) => $b->where('warehouse_id', (int) $warehouseId));
            })
            ->when($stockCondition === 'habis', function ($query) use ($stockSubquery): void {
                $query->whereRaw("({$stockSubquery->toSql()}) <= 0", $stockSubquery->getBindings());
            })
            ->when($stockCondition === 'menipis', function ($query) use ($stockSubquery): void {
                $query->whereRaw(
                    "({$stockSubquery->toSql()}) > 0 AND tb_items.min_stock > 0 AND ({$stockSubquery->toSql()}) <= tb_items.min_stock",
                    array_merge($stockSubquery->getBindings(), $stockSubquery->getBindings())
                );
            })
            ->when($stockCondition === 'normal', function ($query) use ($stockSubquery): void {
                $query->whereRaw(
                    "({$stockSubquery->toSql()}) > 0 AND (tb_items.min_stock <= 0 OR ({$stockSubquery->toSql()}) > tb_items.min_stock)",
                    array_merge($stockSubquery->getBindings(), $stockSubquery->getBindings())
                );
            })
            ->orderBy('tb_items.name')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        return view('client.master.items.index', [
            'items' => $items,
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->orderBy('name')->get(),
            'warehouses' => Warehouse::query()->orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
                'brand_id' => $brandId,
                'status' => $status,
                'warehouse_id' => $warehouseId,
                'stock_condition' => $stockCondition,
            ],
        ]);
    }

    public function create(): View
    {
        return view('client.master.items.create', [
            'categories' => Category::query()->where('status', 'Aktif')->orderBy('name')->pluck('name', 'id')->all(),
            'brands' => Brand::query()->where('status', 'Aktif')->orderBy('name')->pluck('name', 'id')->all(),
            'units' => Unit::query()->where('status', 'Aktif')->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $item = new Item;
        $item->fill($request->validated());
        $item->forceFill(['status' => 'Aktif']);
        $item->save();

        return redirect()
            ->route('client.master.items.index')
            ->with('success', "Barang {$item->name} berhasil ditambahkan.");
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'brand', 'unit', 'stockBalances.warehouse']);

        return view('client.master.items.show', [
            'item' => $item,
            'totalStock' => (float) $item->stockBalances->sum('quantity'),
        ]);
    }

    public function edit(Item $item): View
    {
        return view('client.master.items.edit', [
            'item' => $item,
            'categories' => Category::query()->orderBy('name')->pluck('name', 'id')->all(),
            'brands' => Brand::query()->orderBy('name')->pluck('name', 'id')->all(),
            'units' => Unit::query()->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()
            ->route('client.master.items.index')
            ->with('success', "Barang {$item->name} berhasil diperbarui.");
    }

    public function toggleStatus(Item $item): RedirectResponse
    {
        $nextStatus = $item->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $item->forceFill(['status' => $nextStatus])->save();

        return back()->with('success', "Status barang {$item->name} diubah menjadi {$nextStatus}.");
    }
}

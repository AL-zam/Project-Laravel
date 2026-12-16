<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Inventory\StoreWarehouseRequest;
use App\Http\Requests\Client\Inventory\UpdateWarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $warehouses = Warehouse::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['Aktif', 'Nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        return view('client.inventory.warehouses.index', [
            'warehouses' => $warehouses,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('client.inventory.warehouses.create');
    }

    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        $warehouse = new Warehouse;
        $warehouse->fill($request->validated());
        $warehouse->forceFill(['status' => 'Aktif']);
        $warehouse->save();

        return redirect()
            ->route('client.inventory.warehouses.index')
            ->with('success', "Gudang {$warehouse->name} berhasil ditambahkan.");
    }

    public function show(Warehouse $warehouse): View
    {
        $warehouse->load(['stockBalances.item.unit']);

        return view('client.inventory.warehouses.show', [
            'warehouse' => $warehouse,
        ]);
    }

    public function edit(Warehouse $warehouse): View
    {
        return view('client.inventory.warehouses.edit', [
            'warehouse' => $warehouse,
        ]);
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse): RedirectResponse
    {
        $warehouse->update($request->validated());

        return redirect()
            ->route('client.inventory.warehouses.index')
            ->with('success', "Gudang {$warehouse->name} berhasil diperbarui.");
    }

    public function toggleStatus(Warehouse $warehouse): RedirectResponse
    {
        $nextStatus = $warehouse->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $warehouse->forceFill(['status' => $nextStatus])->save();

        return back()->with('success', "Status gudang {$warehouse->name} diubah menjadi {$nextStatus}.");
    }
}

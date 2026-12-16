<?php

namespace App\Http\Controllers\Client\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Master\StoreUnitRequest;
use App\Http\Requests\Client\Master\UpdateUnitRequest;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $units = Unit::query()
            ->when($search !== '', function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('symbol', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['Aktif', 'Nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        return view('client.master.units.index', [
            'units' => $units,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('client.master.units.create');
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        $unit = new Unit;
        $unit->fill($request->validated());
        $unit->forceFill(['status' => 'Aktif']);
        $unit->save();

        return redirect()
            ->route('client.master.units.index')
            ->with('success', "Satuan {$unit->name} berhasil ditambahkan.");
    }

    public function edit(Unit $unit): View
    {
        return view('client.master.units.edit', [
            'unit' => $unit,
        ]);
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        $unit->update($request->validated());

        return redirect()
            ->route('client.master.units.index')
            ->with('success', "Satuan {$unit->name} berhasil diperbarui.");
    }

    public function toggleStatus(Unit $unit): RedirectResponse
    {
        $nextStatus = $unit->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $unit->forceFill(['status' => $nextStatus])->save();

        return back()->with('success', "Status satuan {$unit->name} diubah menjadi {$nextStatus}.");
    }
}

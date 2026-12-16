<?php

namespace App\Http\Controllers\Client\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Master\StoreBrandRequest;
use App\Http\Requests\Client\Master\UpdateBrandRequest;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $brands = Brand::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when(in_array($status, ['Aktif', 'Nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        return view('client.master.brands.index', [
            'brands' => $brands,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('client.master.brands.create');
    }

    public function store(StoreBrandRequest $request): RedirectResponse
    {
        $brand = new Brand;
        $brand->fill($request->validated());
        $brand->forceFill(['status' => 'Aktif']);
        $brand->save();

        return redirect()
            ->route('client.master.brands.index')
            ->with('success', "Merek {$brand->name} berhasil ditambahkan.");
    }

    public function edit(Brand $brand): View
    {
        return view('client.master.brands.edit', [
            'brand' => $brand,
        ]);
    }

    public function update(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        $brand->update($request->validated());

        return redirect()
            ->route('client.master.brands.index')
            ->with('success', "Merek {$brand->name} berhasil diperbarui.");
    }

    public function toggleStatus(Brand $brand): RedirectResponse
    {
        $nextStatus = $brand->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $brand->forceFill(['status' => $nextStatus])->save();

        return back()->with('success', "Status merek {$brand->name} diubah menjadi {$nextStatus}.");
    }
}

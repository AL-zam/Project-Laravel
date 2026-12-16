<?php

namespace App\Http\Controllers\Client\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Master\StoreCategoryRequest;
use App\Http\Requests\Client\Master\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $categories = Category::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when(in_array($status, ['Aktif', 'Nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        return view('client.master.categories.index', [
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('client.master.categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = new Category;
        $category->fill($request->validated());
        $category->forceFill(['status' => 'Aktif']);
        $category->save();

        return redirect()
            ->route('client.master.categories.index')
            ->with('success', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function edit(Category $category): View
    {
        return view('client.master.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('client.master.categories.index')
            ->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    public function toggleStatus(Category $category): RedirectResponse
    {
        $nextStatus = $category->status === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $category->forceFill(['status' => $nextStatus])->save();

        return back()->with('success', "Status kategori {$category->name} diubah menjadi {$nextStatus}.");
    }
}

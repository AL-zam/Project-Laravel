<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Enums\StockOpnameStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Inventory\UpdateStockOpnameDetailRequest;
use App\Models\StockOpname;
use App\Services\Inventory\StockOpnameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockOpnameDetailController extends Controller
{
    public function __construct(
        private readonly StockOpnameService $opnameService,
    ) {}

    public function edit(StockOpname $opname): View|RedirectResponse
    {
        if ($opname->status !== StockOpnameStatus::DRAFT->value) {
            return redirect()
                ->route('client.inventory.opnames.show', $opname)
                ->with('error', 'Hasil opname hanya dapat diisi saat berstatus draf.');
        }

        $opname->load(['warehouse', 'details.item.unit']);

        return view('client.inventory.opnames.count', [
            'opname' => $opname,
        ]);
    }

    public function update(UpdateStockOpnameDetailRequest $request, StockOpname $opname): RedirectResponse
    {
        $this->opnameService->updateDetails(
            $request->user(),
            $opname,
            $request->validated('physical_quantities'),
        );

        return redirect()
            ->route('client.inventory.opnames.show', $opname)
            ->with('success', "Hasil perhitungan fisik untuk {$opname->code} berhasil disimpan.");
    }
}
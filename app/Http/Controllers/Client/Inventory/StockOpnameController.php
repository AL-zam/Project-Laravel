<?php

namespace App\Http\Controllers\Client\Inventory;

use App\Enums\StockOpnameStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Inventory\ConfirmStockOpnameRequest;
use App\Http\Requests\Client\Inventory\StoreStockOpnameRequest;
use App\Models\StockOpname;
use App\Models\Warehouse;
use App\Services\Inventory\StockOpnameService;
use App\Support\SubmissionToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function __construct(
        private readonly StockOpnameService $opnameService,
    ) {}

    public function index(Request $request): View
    {
        $warehouseId = $request->integer('warehouse_id') ?: null;
        $status = trim((string) $request->query('status', ''));

        $opnames = StockOpname::query()
            ->with(['warehouse', 'user'])
            ->withCount('details')
            ->when($warehouseId !== null, fn ($query) => $query->where('warehouse_id', $warehouseId))
            ->when(in_array($status, ['draft', 'confirmed', 'cancelled'], true), fn ($q) => $q->where('status', $status))
            ->orderByDesc('opname_date')
            ->orderByDesc('id')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        $warehouses = Warehouse::query()
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('client.inventory.opnames.index', [
            'opnames' => $opnames,
            'warehouses' => $warehouses,
            'filters' => [
                'warehouse_id' => $warehouseId,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        $warehouses = Warehouse::query()
            ->where('status', 'Aktif')
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return view('client.inventory.opnames.create', [
            'warehouses' => $warehouses,
        ]);
    }

    public function store(StoreStockOpnameRequest $request): RedirectResponse
    {
        $opname = $this->opnameService->createDraft($request->user(), $request->validated());

        return redirect()
            ->route('client.inventory.opnames.count', $opname)
            ->with('success', "Draf stock opname {$opname->code} berhasil dibuat. Silakan isi hasil perhitungan fisik.");
    }

    public function show(StockOpname $opname): View
    {
        $opname->load(['warehouse', 'user', 'details.item.unit']);

        $uncheckedCount = $opname->details->filter(fn ($d): bool => $d->physical_quantity === null)->count();

        return view('client.inventory.opnames.show', [
            'opname' => $opname,
            'uncheckedCount' => $uncheckedCount,
            'statusEnum' => StockOpnameStatus::tryFrom($opname->status) ?? StockOpnameStatus::DRAFT,
            'confirmToken' => SubmissionToken::issue('opname_confirm_'.$opname->id),
        ]);
    }

    public function confirm(ConfirmStockOpnameRequest $request, StockOpname $opname): RedirectResponse
    {
        $scope = 'opname_confirm_'.$opname->id;
        if (! SubmissionToken::consume($scope, $request->input('submission_token'))) {
            return redirect()
                ->route('client.inventory.opnames.show', $opname)
                ->with('error', 'Konfirmasi duplikat terdeteksi. Stock opname sudah diproses.');
        }

        $this->opnameService->confirm($request->user(), $opname);

        return redirect()
            ->route('client.inventory.opnames.show', $opname)
            ->with('success', "Stock opname {$opname->code} berhasil dikonfirmasi dan selisih stok telah disesuaikan.");
    }

    public function cancel(Request $request, StockOpname $opname): RedirectResponse
    {
        $this->opnameService->cancel($request->user(), $opname);

        return redirect()
            ->route('client.inventory.opnames.show', $opname)
            ->with('success', "Stock opname {$opname->code} berhasil dibatalkan tanpa mengubah saldo stok.");
    }
}
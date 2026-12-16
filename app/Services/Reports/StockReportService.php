<?php

namespace App\Services\Reports;

use App\Support\ClientContext;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockReportService
{
    public function __construct(
        private ClientContext $context
    ) {}

    private function baseQuery(array $filters = [])
    {
        $clientId = $this->context->clientId();

        if ($clientId === null) {
            throw new RuntimeException('Client context belum tersedia.');
        }

        $query = DB::table('tb_stock_balances as sb')
            ->join('tb_items as i', function ($join) {
                $join->on('i.id', '=', 'sb.item_id')
                    ->on('i.client_id', '=', 'sb.client_id');
            })
            ->join('tb_warehouses as w', function ($join) {
                $join->on('w.id', '=', 'sb.warehouse_id')
                    ->on('w.client_id', '=', 'sb.client_id');
            })
            ->leftJoin('tb_categories as c', function ($join) {
                $join->on('c.id', '=', 'i.category_id')
                    ->on('c.client_id', '=', 'sb.client_id');
            })
            ->leftJoin('tb_units as u', function ($join) {
                $join->on('u.id', '=', 'i.unit_id')
                    ->on('u.client_id', '=', 'sb.client_id');
            })
            ->where('sb.client_id', $clientId)
            ->select(
                'i.id as item_id',
                'i.code as item_code',
                'i.name as item_name',
                'i.min_stock',
                'c.name as category_name',
                'u.name as unit_name',
                'u.symbol as unit_symbol',
                'w.id as warehouse_id',
                'w.code as warehouse_code',
                'w.name as warehouse_name',
                'sb.quantity'
            )
            ->selectRaw("
                CASE
                    WHEN sb.quantity = 0 THEN 'Habis'
                    WHEN sb.quantity <= i.min_stock THEN 'Menipis'
                    ELSE 'Normal'
                END as stock_status
            ");

        if (!empty($filters['warehouse_id'])) {
            $query->where('sb.warehouse_id', $filters['warehouse_id']);
        }

        if (!empty($filters['item_id'])) {
            $query->where('i.id', $filters['item_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('i.category_id', $filters['category_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('i.name', 'like', "%{$search}%")
                    ->orWhere('i.code', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function getReport(array $filters = [])
    {
        return $this->baseQuery($filters)
            ->orderBy('i.name')
            ->orderBy('w.name')
            ->get();
    }

    public function getSummary(array $filters = []): array
    {
        $rows = $this->baseQuery($filters)->get();

        return [
            'total_items' => $rows->unique('item_id')->count(),
            'total_quantity' => $rows->sum('quantity'),
            'low_stock' => $rows->where('stock_status', 'Menipis')->count(),
            'out_of_stock' => $rows->where('stock_status', 'Habis')->count(),
        ];
    }
}

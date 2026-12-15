<?php

namespace App\Services\Reports;

use App\Support\ClientContext;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockMovementReportService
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

        $query = DB::table('tb_stock_transactions as st')
            ->join('tb_items as i', function ($join) { $join->on('i.id', '=', 'st.item_id')->on('i.client_id', '=', 'st.client_id'); })
            ->join('tb_warehouses as w', function ($join) { $join->on('w.id', '=', 'st.warehouse_id')->on('w.client_id', '=', 'st.client_id'); })
            ->leftJoin('tb_users as u', function ($join) { $join->on('u.id', '=', 'st.user_id')->on('u.client_id', '=', 'st.client_id'); })
            ->where('st.client_id', $clientId)
            ->select(
                'st.id',
                'st.type',
                'st.quantity',
                'st.reference_code',
                'st.source',
                'st.destination',
                'st.purpose',
                'st.note',
                'st.occurred_at',
                'st.balance_after',
                'i.id as item_id',
                'i.code as item_code',
                'i.name as item_name',
                'w.id as warehouse_id',
                'w.name as warehouse_name',
                'u.name as user_name'
            );

        if (!empty($filters['date_from'])) {
            $query->whereDate('st.occurred_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('st.occurred_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['item_id'])) {
            $query->where('st.item_id', $filters['item_id']);
        }

        if (!empty($filters['warehouse_id'])) {
            $query->where('st.warehouse_id', $filters['warehouse_id']);
        }

        if (!empty($filters['type'])) {
            $query->where('st.type', $filters['type']);
        }

        if (!empty($filters['category_id'])) {
            $query->whereExists(function ($sub) use ($filters) {
                $sub->selectRaw('1')
                    ->from('tb_items as filter_items')
                    ->whereColumn('filter_items.id', 'st.item_id')
                    ->where('filter_items.category_id', $filters['category_id'])->whereColumn('filter_items.client_id', 'st.client_id');
            });
        }

        return $query;
    }

    public function getInOutReport(array $filters = [])
    {
        return $this->baseQuery($filters)
            ->whereIn('st.type', ['IN', 'OUT'])
            ->orderBy('st.occurred_at')
            ->orderBy('st.id')
            ->get();
    }

    public function getItemHistory(int $itemId, array $filters = [])
    {
        $filters['item_id'] = $itemId;

        return $this->baseQuery($filters)
            ->orderBy('st.occurred_at')
            ->orderBy('st.id')
            ->get();
    }
}


<?php

namespace App\Services\Reports;

use App\Support\ClientContext;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WarehouseTransferReportService
{
    public function __construct(
        private ClientContext $context
    ) {}

    public function getReport(array $filters = [])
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
            ->whereIn('st.type', ['TRANSFER_OUT', 'TRANSFER_IN'])
            ->select(
                'st.id',
                'st.type',
                'st.reference_code',
                'st.quantity',
                'st.source',
                'st.destination',
                'st.purpose',
                'st.note',
                'st.occurred_at',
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

        return $query
            ->orderBy('st.occurred_at')
            ->orderBy('st.id')
            ->get();
    }
}


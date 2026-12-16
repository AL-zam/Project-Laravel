<?php

namespace App\Http\Controllers\Client\Reports;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Reports\ReportFilterRequest;
use App\Services\Reports\StockReportService;
use Illuminate\Support\Facades\Gate;

class StockReportController extends Controller
{
    public function __invoke(
        ReportFilterRequest $request,
        StockReportService $service
    ) {
        Gate::authorize('viewAny', 'report');

        $filters = $request->validated();

        return view('client.reports.stock', [
            'rows' => $service->getReport($filters),
            'summary' => $service->getSummary($filters),
            'filters' => $filters,
        ]);
    }
}

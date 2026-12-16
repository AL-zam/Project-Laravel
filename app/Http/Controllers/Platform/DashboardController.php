<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $summary = Client::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'Aktif' THEN 1 ELSE 0 END) as aktif, SUM(CASE WHEN status = 'Nonaktif' THEN 1 ELSE 0 END) as nonaktif")
            ->first();

        return view('platform.dashboard.index', [
            'stats' => [
                'total' => (int) ($summary->total ?? 0),
                'aktif' => (int) ($summary->aktif ?? 0),
                'nonaktif' => (int) ($summary->nonaktif ?? 0),
            ],
        ]);
    }
}

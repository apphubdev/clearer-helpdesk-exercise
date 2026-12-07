<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Tickets\TicketStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __invoke(Request $request, TicketStats $stats)
    {
        $store = $request->user()->store;
        $days = config('helpdesk.dashboard_days');

        // The stats queries are slow on big stores, so cache them briefly. Keyed on the
        // store's local date so the cache rolls over at the store's midnight, not ours.
        $series = Cache::remember(
            "dashboard:{$days}:".now($store->timezone)->toDateString(),
            now()->addMinutes(10),
            fn () => $stats->forStore($store, $days),
        );

        return view('admin.dashboard', [
            'store' => $store,
            'series' => $series,
            'week' => $stats->totals($series, 7),
            'month' => $stats->totals($series, count($series)),
        ]);
    }
}

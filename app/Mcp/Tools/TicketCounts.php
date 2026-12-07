<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('How many tickets were opened and solved per day over the last N days (default 7), with totals.')]
class TicketCounts extends Tool
{
    public function handle(Request $request): Response
    {
        $storeId = $request->get('store_id');
        $days = max(1, (int) $request->get('days', 7));
        $since = now()->subDays($days - 1)->startOfDay();

        $opened = DB::table('tickets')
            ->where('store_id', $storeId)
            ->where('created_at', '>=', $since)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $solved = DB::table('tickets')
            ->where('store_id', $storeId)
            ->where('status', 'solved')
            ->where('solved_at', '>=', $since)
            ->selectRaw('date(solved_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $series = [];
        for ($d = 0; $d < $days; $d++) {
            $day = $since->copy()->addDays($d)->toDateString();
            $series[] = ['day' => $day, 'opened' => (int) ($opened[$day] ?? 0), 'solved' => (int) ($solved[$day] ?? 0)];
        }

        return Response::json([
            'days' => $series,
            'total_opened' => array_sum(array_column($series, 'opened')),
            'total_solved' => array_sum(array_column($series, 'solved')),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'store_id' => $schema->integer()->description('The store to count tickets for.')->required(),
            'days' => $schema->integer()->description('How many days back, including today. Default 7.'),
        ];
    }
}

<?php

namespace App\Services\Tickets;

use App\Models\Store;
use App\Models\Ticket;
use Carbon\CarbonImmutable;

class TicketStats
{
    /**
     * Tickets opened and solved per day, in the store's own timezone.
     * Duplicates and spam aren't real work, so they don't count as solved.
     */
    public function forStore(Store $store, int $days): array
    {
        $tz = $store->timezone;
        $start = CarbonImmutable::now($tz)->subDays($days - 1)->startOfDay();

        $series = [];
        for ($d = 0; $d < $days; $d++) {
            $series[$start->addDays($d)->toDateString()] = ['opened' => 0, 'solved' => 0];
        }

        Ticket::where('store_id', $store->id)
            ->where('created_at', '>=', $start->utc())
            ->pluck('created_at')
            ->each(function ($createdAt) use (&$series, $tz) {
                $day = $createdAt->copy()->setTimezone($tz)->toDateString();
                if (isset($series[$day])) {
                    $series[$day]['opened']++;
                }
            });

        Ticket::where('store_id', $store->id)
            ->where('status', 'solved')
            ->whereNotIn('resolution', ['duplicate', 'spam'])
            ->where('solved_at', '>=', $start->utc())
            ->pluck('solved_at')
            ->each(function ($solvedAt) use (&$series, $tz) {
                $day = $solvedAt->copy()->setTimezone($tz)->toDateString();
                if (isset($series[$day])) {
                    $series[$day]['solved']++;
                }
            });

        return $series;
    }

    public function totals(array $series, int $lastDays): array
    {
        $slice = array_slice($series, -$lastDays, null, true);

        return [
            'opened' => array_sum(array_column($slice, 'opened')),
            'solved' => array_sum(array_column($slice, 'solved')),
        ];
    }
}

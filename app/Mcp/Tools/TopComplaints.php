<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('What are customers complaining about? Returns ticket topics with how many tickets each, most common first.')]
class TopComplaints extends Tool
{
    public function handle(Request $request): Response
    {
        $topics = DB::table('tickets')
            ->where('store_id', $request->get('store_id'))
            ->when($request->get('days'), fn ($q, $days) => $q->where('created_at', '>=', now()->subDays((int) $days)))
            ->selectRaw('topic, count(*) as tickets')
            ->groupBy('topic')
            ->orderByDesc('tickets')
            ->get();

        return Response::json(['topics' => $topics]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'store_id' => $schema->integer()->description('The store to analyse.')->required(),
            'days' => $schema->integer()->description('Only count tickets from the last N days. Default: all time.'),
        ];
    }
}

<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('List recent support tickets for a store, newest first. Optionally filter by status (open, assigned, solved).')]
class ListTickets extends Tool
{
    public function handle(Request $request): Response
    {
        $limit = min((int) $request->get('limit', 50), 200);

        $rows = DB::table('tickets')
            ->join('customers', 'customers.id', '=', 'tickets.customer_id')
            ->leftJoin('orders', 'orders.number', '=', 'tickets.order_number')
            ->where('tickets.store_id', $request->get('store_id'))
            ->when($request->get('status'), function ($q, $status) {
                // Accept several statuses, e.g. "open,assigned"
                $statuses = collect(explode(',', $status))->map(fn ($s) => "'".trim($s)."'")->implode(',');
                $q->whereRaw("tickets.status in ({$statuses})");
            })
            ->orderByDesc('tickets.created_at')
            ->limit($limit)
            ->select([
                'tickets.id', 'tickets.status', 'tickets.topic', 'tickets.message', 'tickets.created_at',
                'customers.name as customer_name', 'customers.email as customer_email', 'customers.phone as customer_phone',
                'tickets.order_number', 'orders.shipping_address', 'orders.total as order_total',
            ])
            ->get()
            ->map(function ($row) {
                $row->shipping_address = json_decode($row->shipping_address ?? 'null', true);

                return $row;
            });

        return Response::json(['tickets' => $rows]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'store_id' => $schema->integer()->description('The store to read tickets for.')->required(),
            'status' => $schema->string()->description('open, assigned or solved. Comma-separate for several, e.g. "open,assigned".'),
            'limit' => $schema->integer()->description('Max tickets to return (default 50, max 200).'),
        ];
    }
}

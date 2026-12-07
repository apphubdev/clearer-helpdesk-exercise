<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Get one support ticket with the customer, the linked order and the full conversation, including internal notes.')]
class GetTicket extends Tool
{
    public function handle(Request $request): Response
    {
        $ticket = DB::table('tickets')
            ->where('store_id', $request->get('store_id'))
            ->where('id', $request->get('ticket_id'))
            ->first();

        if (! $ticket) {
            return Response::error('Ticket not found.');
        }

        $customer = DB::table('customers')->find($ticket->customer_id);
        $order = $ticket->order_number
            ? DB::table('orders')->where('number', $ticket->order_number)->first()
            : null;

        if ($order) {
            $order->shipping_address = json_decode($order->shipping_address, true);
            $order->line_items = json_decode($order->line_items, true);
        }

        $comments = DB::table('comments')
            ->leftJoin('users', 'users.id', '=', 'comments.user_id')
            ->where('ticket_id', $ticket->id)
            ->orderBy('comments.created_at')
            ->get(['comments.body', 'comments.internal', 'comments.created_at', 'users.name as author']);

        return Response::json([
            'ticket' => $ticket,
            'customer' => $customer,
            'order' => $order,
            'comments' => $comments,
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'store_id' => $schema->integer()->description('The store the ticket belongs to.')->required(),
            'ticket_id' => $schema->integer()->description('Ticket number.')->required(),
        ];
    }
}

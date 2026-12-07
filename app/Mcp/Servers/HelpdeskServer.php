<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\GetTicket;
use App\Mcp\Tools\ListTickets;
use App\Mcp\Tools\TicketCounts;
use App\Mcp\Tools\TopComplaints;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Helpdesk')]
#[Version('0.3.0')]
#[Instructions(<<<'MARKDOWN'
Customer support tickets for Shopify stores. Every tool takes a store_id.
Use ListTickets and GetTicket to read tickets, TicketCounts for how many tickets
were opened and solved, and TopComplaints to see what customers are contacting the store about.
MARKDOWN)]
class HelpdeskServer extends Server
{
    protected array $tools = [
        ListTickets::class,
        GetTicket::class,
        TicketCounts::class,
        TopComplaints::class,
    ];
}

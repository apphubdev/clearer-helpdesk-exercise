<?php

use App\Http\Middleware\McpApiKey;
use App\Mcp\Servers\HelpdeskServer;
use Laravel\Mcp\Facades\Mcp;

// HTTP transport for remote assistants (Claude, ChatGPT, etc.)
Mcp::web('/mcp', HelpdeskServer::class)->middleware([McpApiKey::class]);

// stdio transport for local clients: php artisan mcp:start helpdesk
Mcp::local('helpdesk', HelpdeskServer::class);

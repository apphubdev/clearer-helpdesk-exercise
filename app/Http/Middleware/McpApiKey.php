<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class McpApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->bearerToken() ?? $request->header('X-Api-Key');

        if (! $key || ! hash_equals((string) config('helpdesk.mcp_api_key'), $key)) {
            return response()->json(['error' => 'Invalid API key'], 401);
        }

        return $next($request);
    }
}

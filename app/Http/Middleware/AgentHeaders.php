<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgentHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('/') && str_contains($request->header('Accept', ''), 'text/markdown')) {
            $content = file_get_contents(public_path('llms.txt'));

            return response($content, 200, ['Content-Type' => 'text/markdown; charset=utf-8']);
        }

        $response = $next($request);

        $response->headers->set(
            'Link',
            '</llms.txt>; rel="alternate"; type="text/markdown", </.well-known/mcp/server-card.json>; rel="describedby"; type="application/json"'
        );

        return $response;
    }
}

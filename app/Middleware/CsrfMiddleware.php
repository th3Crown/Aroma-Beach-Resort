<?php
namespace App\Middleware;

use Core\{Middleware, Request, Response};

final class CsrfMiddleware implements Middleware
{
    public function handle(Request $request, callable $next): Response
    {
        if ($request->method !== 'GET' && !hash_equals(csrf_token(), (string)$request->input('_csrf'))) {
            return new Response('Invalid CSRF token', 419);
        }
        return $next($request);
    }
}

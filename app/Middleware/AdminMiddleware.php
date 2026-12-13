<?php
namespace App\Middleware;

use Core\{Middleware, Request, Response};

final class AdminMiddleware implements Middleware
{
    public function handle(Request $request, callable $next): Response
    {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            return new Response('Forbidden', 403);
        }
        return $next($request);
    }
}

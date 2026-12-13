<?php
namespace App\Middleware;

use Core\{Middleware, Request, Response};

final class StaffMiddleware implements Middleware
{
    public function handle(Request $request, callable $next): Response
    {
        if (!in_array($_SESSION['user']['role'] ?? '', ['staff', 'admin'], true)) {
            return new Response('Forbidden', 403);
        }
        return $next($request);
    }
}

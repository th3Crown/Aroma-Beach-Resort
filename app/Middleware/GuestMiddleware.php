<?php
namespace App\Middleware;

use Core\{Middleware, Request, Response};

final class GuestMiddleware implements Middleware
{
    public function handle(Request $request, callable $next): Response
    {
        $user = auth_user();
        if ($user) redirect(in_array($user['role'], ['staff', 'admin'], true) ? '/admin' : '/my/reservations');
        return $next($request);
    }
}

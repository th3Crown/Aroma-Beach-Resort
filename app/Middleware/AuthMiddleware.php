<?php
namespace App\Middleware;

use App\Models\User;
use Core\{Middleware, Request, Response};

final class AuthMiddleware implements Middleware
{
    public function handle(Request $request, callable $next): Response
    {
        if (empty($_SESSION['user'])) redirect('/login');
        $u = User::find((int)$_SESSION['user']['id']);
        if (!$u || !$u['is_active']) {
            $_SESSION = [];
            session_destroy();
            session_start();
            flash('error', 'Your account is not active.');
            redirect('/login');
        }
        $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'role' => $u['role']];
        return $next($request);
    }
}

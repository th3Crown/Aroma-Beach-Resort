<?php
namespace App\Controllers\Auth;

use App\Requests\RegisterRequest;
use App\Services\AuthService;
use Core\{Controller, Request, Response};

final class AuthController extends Controller
{
    public function __construct(private AuthService $auth = new AuthService()) {}

    public function showLogin(Request $r): Response    { return $this->view('auth/login'); }
    public function showRegister(Request $r): Response { return $this->view('auth/register'); }

    public function login(Request $r): Response
    {
        if (!$this->auth->attempt((string)$r->input('email'), (string)$r->input('password'))) {
            flash('error', 'Invalid email or password.');
            redirect('/login');
        }
        redirect(in_array(auth_user()['role'], ['staff', 'admin'], true) ? '/admin' : '/my/reservations');
    }

    public function register(Request $r): Response
    {
        $v = RegisterRequest::validate($r->body);
        if (!$v->passes()) { $_SESSION['_old'] = $r->body; flash('error', 'Please complete all fields.'); redirect('/register'); }
        try { $this->auth->register($r->body); }
        catch (\DomainException $e) { flash('error', $e->getMessage()); redirect('/register'); }
        flash('success', 'Account created. Please log in.');
        redirect('/login');
    }

    public function logout(Request $r): Response
    {
        $_SESSION = []; session_destroy();
        redirect('/');
    }

    public function googleRedirect(Request $r): Response { return new Response('TODO: Google OAuth redirect'); }
    public function googleCallback(Request $r): Response { return new Response('TODO: Google OAuth callback'); }
}

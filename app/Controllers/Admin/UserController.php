<?php
namespace App\Controllers\Admin;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use Core\{Controller, Paginator, Request, Response};

final class UserController extends Controller
{
    private const BACK = '/admin/users';

    public function index(Request $r): Response
    {
        $role = (string)$r->input('role', 'all');
        $q = trim((string)$r->input('q', ''));
        $repo = new UserRepository();
        $pager = new Paginator($repo->count($role, $q), (int)$r->input('page', 1), 10);

        return $this->view('admin/users/index', [
            'title' => 'Users', 'active' => 'users',
            'rows' => $repo->list($role, $q, $pager->perPage, $pager->offset),
            'pager' => $pager, 'role' => $role, 'q' => $q, 'counts' => $repo->counts(),
        ], 'layouts/admin');
    }

    public function store(Request $r): Response
    {
        $in = $r->body;
        $name = form_text($in, 'name', 120);
        $email = form_text($in, 'email', 160);
        $role = $in['role'] ?? '';
        $password = (string)($in['password'] ?? '');
        $error = null;
        if ($name === '') $error = 'Enter a name';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email';
        elseif (!in_array($role, ['staff', 'admin'], true)) $error = 'Choose staff or admin';
        elseif (mb_strlen($password) < 8) $error = 'Password needs at least 8 characters';
        if (!$error) {
            try {
                (new AuthService())->createUser(['name' => $name, 'email' => $email, 'mobile' => form_text($in, 'mobile', 20), 'password' => $password], $role);
            } catch (\DomainException $e) {
                $error = $e->getMessage();
            }
        }
        flash($error ? 'error' : 'success', $error ?: $name . ' can now sign in as ' . $role);
        back_within(self::BACK, self::BACK);
    }

    public function role(Request $r): Response
    {
        $u = User::find((int)$r->params['id']);
        $role = $r->input('role');
        if (!$u || !in_array($role, ['customer', 'staff', 'admin'], true)) { flash('error', 'Choose a valid role'); back_within(self::BACK, self::BACK); }
        if ((int)$u['id'] === auth_user()['id'] && $role !== 'admin') { flash('error', 'You cannot lower your own role'); back_within(self::BACK, self::BACK); }
        if ($u['role'] === 'admin' && $role !== 'admin' && $u['is_active'] && (new UserRepository())->activeAdmins() < 2) {
            flash('error', 'Keep at least one active admin'); back_within(self::BACK, self::BACK);
        }
        User::update((int)$u['id'], ['role' => $role]);
        flash('success', $u['name'] . ' is now ' . $role);
        back_within(self::BACK, self::BACK);
    }

    public function toggleActive(Request $r): Response
    {
        $u = User::find((int)$r->params['id']);
        if (!$u) { flash('error', 'User not found'); back_within(self::BACK, self::BACK); }
        if ((int)$u['id'] === auth_user()['id']) { flash('error', 'You cannot disable your own account'); back_within(self::BACK, self::BACK); }
        if ($u['is_active'] && $u['role'] === 'admin' && (new UserRepository())->activeAdmins() < 2) {
            flash('error', 'Keep at least one active admin'); back_within(self::BACK, self::BACK);
        }
        User::update((int)$u['id'], ['is_active' => $u['is_active'] ? 0 : 1]);
        flash('success', $u['name'] . ($u['is_active'] ? ' can no longer sign in' : ' can sign in again'));
        back_within(self::BACK, self::BACK);
    }
}

<?php
namespace App\Services;

use App\Models\User;
use Core\Database;

final class AuthService
{
    public function register(array $d): int
    {
        if ($this->findByEmail($d['email'])) throw new \DomainException('Email already registered.');
        return User::create([
            'name' => $d['name'], 'mobile' => $d['mobile'], 'email' => $d['email'],
            'password' => password_hash($d['password'], PASSWORD_DEFAULT), 'role' => 'customer',
        ]);
    }

    public function createUser(array $d, string $role): int
    {
        if ($this->findByEmail($d['email'])) throw new \DomainException('Email already registered.');
        return User::create([
            'name' => $d['name'], 'mobile' => $d['mobile'] ?? '', 'email' => $d['email'],
            'password' => password_hash($d['password'], PASSWORD_DEFAULT), 'role' => $role,
        ]);
    }

    public function attempt(string $email, string $password): bool
    {
        $u = $this->findByEmail($email);
        if (!$u || !$u['is_active'] || !$u['password'] || !password_verify($password, $u['password'])) return false;
        $this->login($u);
        return true;
    }

    public function loginWithGoogle(string $googleId, string $email, string $name): void
    {
        $u = $this->findByEmail($email);
        if (!$u) {
            $id = User::create(['name' => $name, 'email' => $email, 'mobile' => '', 'google_id' => $googleId, 'role' => 'customer']);
            $u = User::find($id);
        } elseif (!$u['google_id']) {
            User::update((int)$u['id'], ['google_id' => $googleId]);
        }
        $this->login($u);
    }

    private function login(array $u): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'role' => $u['role']];
    }

    private function findByEmail(string $email): ?array
    {
        return Database::query('SELECT * FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }
}

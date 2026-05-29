<?php
session_start();
require_once __DIR__ . '/db.php';

function loginUser(string $username, string $password): bool
{
    $user = getUserByUsername($username);
    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['password'])) {
        return false;
    }

    $_SESSION['user'] = [
        'username' => $user['username'],
        'role' => $user['role'],
    ];

    return true;
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user']);
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function currentUserRole(): ?string
{
    $user = currentUser();
    return $user['role'] ?? null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (currentUserRole() !== 'admin') {
        header('HTTP/1.1 403 Forbidden');
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Forbidden</title></head><body><h1>Akses ditolak.</h1><p>Hanya admin yang boleh mengakses halaman ini.</p><p><a href="index.php">Kembali</a></p></body></html>';
        exit;
    }
}

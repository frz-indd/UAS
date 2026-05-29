<?php
require __DIR__ . '/includes/auth.php';

$error = '';
if (isLoggedIn()) {
    $role = currentUserRole();
    header('Location: ' . ($role === 'admin' ? 'admin.php' : 'index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Silakan isi username dan password.';
    } elseif (loginUser($username, $password)) {
        $role = currentUserRole();
        header('Location: ' . ($role === 'admin' ? 'admin.php' : 'index.php'));
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pelaporan Sampah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #f7f9fc; margin: 0; }
        .login-card { width: 100%; max-width: 400px; background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,.08); }
        .login-card h1 { margin-bottom: 16px; font-size: 1.75rem; }
        .login-card label { display: block; margin: 12px 0 6px; font-weight: 600; }
        .login-card input { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 8px; }
        .login-card button { width: 100%; margin-top: 18px; padding: 12px; border: none; border-radius: 8px; background: #1d4ed8; color: #fff; cursor: pointer; }
        .login-card .error { margin-bottom: 12px; padding: 12px; background: #fee2e2; color: #b91c1c; border-radius: 8px; }
        .login-card .info { margin-top: 16px; font-size: 0.95rem; color: #555; }
        .login-card .info strong { display: block; margin-top: 6px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Login</h1>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>

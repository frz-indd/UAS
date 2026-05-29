<?php
require __DIR__ . '/includes/db.php';

$pdo = getDatabaseConnection();
$dbName = htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; color: #333; padding: 24px; }
        .card { background: #fff; border-radius: 12px; padding: 24px; max-width: 640px; margin: auto; box-shadow: 0 15px 40px rgba(0,0,0,.08); }
        h1 { margin-top: 0; }
        pre { background: #f4f6fb; border-radius: 10px; padding: 16px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Database Siap</h1>
        <p>Database <strong><?php echo $dbName; ?></strong> berhasil dibuat atau sudah tersedia.</p>
        <p>Tabel <code>users</code> dan <code>reports</code> juga sudah dibuat, beserta akun default.</p>
        <pre>
Admin: admin / admin123
User: user / user123
        </pre>
        <p><a href="login.php">Kembali ke Login</a></p>
    </div>
</body>
</html>

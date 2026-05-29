<?php
require_once __DIR__ . '/config.php';

function getDatabaseConnection(): PDO
{
    static $pdo;
    if ($pdo) {
        return $pdo;
    }

    try {
        $dsn = 'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET ' . DB_CHARSET . ' COLLATE ' . DB_COLLATE);
        $pdo->exec('USE `' . DB_NAME . '`');
        ensureDatabaseTables($pdo);
    } catch (PDOException $exception) {
        echo 'Database error: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8');
        exit;
    }

    return $pdo;
}

function ensureDatabaseTables(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(100) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=" . DB_CHARSET . " COLLATE=" . DB_COLLATE . ";");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `reports` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(255) NOT NULL,
        `address` TEXT NOT NULL,
        `description` TEXT NOT NULL,
        `latitude` VARCHAR(50) NOT NULL,
        `longitude` VARCHAR(50) NOT NULL,
        `photo` VARCHAR(255) DEFAULT NULL,
        `status` ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
        `created_by` VARCHAR(100) DEFAULT NULL,
        `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=" . DB_CHARSET . " COLLATE=" . DB_COLLATE . ";");

    createDefaultUsers($pdo);
}

function createDefaultUsers(PDO $pdo): void
{
    $defaultUsers = [
        'admin' => [
            'password' => '$2y$10$lghm6QAvhPJ8XOg26vD5g.QYqz0YHHDz8zTW1UvBNImOewGf/WuRu',
            'role' => 'admin',
        ],
        'user' => [
            'password' => '$2y$10$Mo2YvFHJmQ9YPrNIzKa5He7zgQ.4FDaC2bpyjNV1Bxbi3fSp7R6YK',
            'role' => 'user',
        ],
    ];

    $checkStmt = $pdo->prepare('SELECT COUNT(*) FROM `users` WHERE `username` = ?');
    $insertStmt = $pdo->prepare('INSERT INTO `users` (`username`, `password`, `role`) VALUES (?, ?, ?)');

    foreach ($defaultUsers as $username => $data) {
        $checkStmt->execute([$username]);
        if ($checkStmt->fetchColumn() == 0) {
            $insertStmt->execute([$username, $data['password'], $data['role']]);
        }
    }
}

function getUserByUsername(string $username): ?array
{
    $stmt = getDatabaseConnection()->prepare('SELECT * FROM `users` WHERE `username` = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    return $user ?: null;
}

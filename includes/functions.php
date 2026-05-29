<?php
require_once __DIR__ . '/db.php';

function sanitize($value)
{
    return htmlspecialchars(trim((string) $value), ENT_QUOTES, 'UTF-8');
}

function loadReports(): array
{
    $stmt = getDatabaseConnection()->query('SELECT * FROM `reports` ORDER BY `created_at` ASC');
    return $stmt->fetchAll();
}

function addReport(array $input): void
{
    $stmt = getDatabaseConnection()->prepare('INSERT INTO `reports` (`name`, `address`, `description`, `latitude`, `longitude`, `photo`, `status`, `created_by`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $input['name'] ?? '',
        $input['address'] ?? '',
        $input['description'] ?? '',
        $input['latitude'] ?? '',
        $input['longitude'] ?? '',
        $input['photo'] ?? '',
        'Baru',
        currentUser()['username'] ?? null,
    ]);
}

function updateReportStatus($id, $status): void
{
    $stmt = getDatabaseConnection()->prepare('UPDATE `reports` SET `status` = ? WHERE `id` = ?');
    $stmt->execute([$status, $id]);
}

function handlePhotoUpload($file)
{
    if (empty($file) || empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed, true)) {
        return '';
    }
    $uploadDir = __DIR__ . '/../data/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('photo_', true) . '.' . strtolower($extension);
    $destination = $uploadDir . '/' . $name;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'data/uploads/' . $name;
    }
    return '';
}

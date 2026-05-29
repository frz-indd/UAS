<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/functions.php';
requireLogin();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $name = sanitize($_POST['name'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $latitude = sanitize($_POST['latitude'] ?? '');
    $longitude = sanitize($_POST['longitude'] ?? '');
    $photoUrl = handlePhotoUpload($_FILES['photo'] ?? null);

    if (!$name || !$address || !$description || !$latitude || !$longitude) {
        $message = 'Semua field wajib diisi dan GPS harus aktif.';
    } else {
        addReport([
            'name' => $name,
            'address' => $address,
            'description' => $description,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'photo' => $photoUrl,
        ]);
        $message = 'Laporan Anda telah terkirim. Terima kasih.';
    }
}
$reports = loadReports();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pelaporan Sampah Liar</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>Sistem Pelaporan Sampah Liar</h1>
            <p>Laporkan tumpukan sampah atau TPS ilegal secara cepat dengan GPS otomatis.</p>
            <p>Halo, <?php echo htmlspecialchars(currentUser()['username'], ENT_QUOTES, 'UTF-8'); ?>. <a href="logout.php">Logout</a></p>
        </div>
    </header>

    <main class="container">
        <?php if ($message): ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <section class="card">
            <h2>Form Pelaporan</h2>
            <form id="reportForm" method="POST" enctype="multipart/form-data">
                <label>Nama</label>
                <input type="text" name="name" required>

                <label>Alamat</label>
                <input type="text" name="address" required>

                <label>Deskripsi Kondisi</label>
                <textarea name="description" rows="4" required></textarea>

                <label>Foto</label>
                <input type="file" name="photo" accept="image/*">

                <div class="gps-row">
                    <div>
                        <label>Latitude</label>
                        <input type="text" name="latitude" id="latitude" readonly required>
                    </div>
                    <div>
                        <label>Longitude</label>
                        <input type="text" name="longitude" id="longitude" readonly required>
                    </div>
                </div>

                <button type="button" id="confirmButton" class="button-primary">Kirim Laporan</button>
                <input type="submit" name="submit_report" id="submitReport" class="hidden">
            </form>
        </section>

        <section class="card">
            <h2>Tracking Pelaporan</h2>
            <?php if (empty($reports)): ?>
                <p>Belum ada laporan masuk.</p>
            <?php else: ?>
                <div class="report-list">
                    <?php foreach (array_reverse($reports) as $report): ?>
                        <article class="report-item">
                            <div class="report-header">
                                <strong><?php echo $report['name']; ?></strong>
                                <span class="status <?php echo strtolower($report['status']); ?>"><?php echo $report['status']; ?></span>
                            </div>
                            <p><strong>Alamat:</strong> <?php echo $report['address']; ?></p>
                            <p><?php echo $report['description']; ?></p>
                            <p><strong>GPS:</strong> <?php echo $report['latitude']; ?>, <?php echo $report['longitude']; ?></p>
                            <?php if ($report['photo']): ?>
                                <div class="photo-preview">
                                    <img src="<?php echo $report['photo']; ?>" alt="Foto Sampah">
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>Cirebon 2026</p>
        </div>
    </footer>

    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <h3>Konfirmasi Pelaporan</h3>
            <p>Pastikan data sudah benar sebelum mengirim laporan.</p>
            <div class="modal-actions">
                <button id="cancelModal" class="button-secondary">Batal</button>
                <button id="submitModal" class="button-primary">Kirim</button>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>

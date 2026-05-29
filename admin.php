<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/functions.php';
requireAdmin();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id = sanitize($_POST['report_id'] ?? '');
    $status = sanitize($_POST['status'] ?? '');
    if ($id && in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) {
        updateReportStatus($id, $status);
        $message = 'Status laporan berhasil diperbarui.';
    }
}
$reports = loadReports();
$statusCounts = [
    'Baru' => 0,
    'Diproses' => 0,
    'Selesai' => 0,
];
foreach ($reports as $report) {
    $statusCounts[$report['status']] = ($statusCounts[$report['status']] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pelaporan Sampah</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-h4eY2ZgcdQkUBO1B/dmEpvt6GOGz4EJb9k832iOZv3itx5qfPuyh+J/QJ/dbj8AqzMxsV7ergP0QZp+nE4p9Nw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.1/css/bootstrap.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sb-admin-2@5.0.1/css/sb-admin-2.min.css" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="admin.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-recycle"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Pelaporan Sampah</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="admin.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Menu</div>
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-arrow-left"></i>
                    <span>Halaman Pelaporan</span></a>
            </li>
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="h4 mb-0 text-gray-800">Dashboard Admin</span>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 text-gray-600">Halo, <?php echo htmlspecialchars(currentUser()['username'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a>
                    </div>
                </nav>
                <div class="container-fluid">
                    <?php if ($message): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Laporan</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($reports); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Baru</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $statusCounts['Baru']; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-bell fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Diproses</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $statusCounts['Diproses']; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-spinner fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Selesai</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $statusCounts['Selesai']; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Grafik Pelaporan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="statusChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Status</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row gx-2">
                                        <div class="col-12 mb-3">
                                            <div class="small-box bg-gradient-warning text-white p-3 rounded">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Baru</div>
                                                        <div class="h5 mb-0 font-weight-bold"><?php echo $statusCounts['Baru']; ?></div>
                                                    </div>
                                                    <i class="fas fa-bell fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <div class="small-box bg-gradient-info text-white p-3 rounded">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Diproses</div>
                                                        <div class="h5 mb-0 font-weight-bold"><?php echo $statusCounts['Diproses']; ?></div>
                                                    </div>
                                                    <i class="fas fa-spinner fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="small-box bg-gradient-success text-white p-3 rounded">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Selesai</div>
                                                        <div class="h5 mb-0 font-weight-bold"><?php echo $statusCounts['Selesai']; ?></div>
                                                    </div>
                                                    <i class="fas fa-check-circle fa-2x"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Daftar Laporan</h6>
                        </div>
                        <div class="card-body">
                            <?php if (empty($reports)): ?>
                                <p>Belum ada laporan masuk.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Nama</th>
                                                <th>Alamat</th>
                                                <th>Status</th>
                                                <th>Waktu</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_reverse($reports) as $report): ?>
                                                <tr>
                                                    <td><?php echo $report['name']; ?></td>
                                                    <td><?php echo $report['address']; ?></td>
                                                    <td><?php echo $report['status']; ?></td>
                                                    <td><?php echo $report['created_at']; ?></td>
                                                    <td>
                                                        <form method="POST" class="d-flex gap-2 align-items-center">
                                                            <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                                                            <select name="status" class="form-select form-select-sm">
                                                                <option value="Baru" <?php echo $report['status'] === 'Baru' ? 'selected' : ''; ?>>Baru</option>
                                                                <option value="Diproses" <?php echo $report['status'] === 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                                                <option value="Selesai" <?php echo $report['status'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                            </select>
                                                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>© Sistem Pelaporan Sampah Liar</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/sb-admin-2@5.0.1/js/sb-admin-2.min.js"></script>
    <script>
        const chartData = {
            labels: ['Baru', 'Diproses', 'Selesai'],
            datasets: [{
                label: 'Jumlah Laporan',
                data: [<?php echo $statusCounts['Baru']; ?>, <?php echo $statusCounts['Diproses']; ?>, <?php echo $statusCounts['Selesai']; ?>],
                backgroundColor: ['#ff7a59', '#f4c542', '#4caf50'],
            }]
        };
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: chartData,
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    </script>
</body>
</html>

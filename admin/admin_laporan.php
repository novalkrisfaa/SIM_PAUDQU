<?php
session_start();
include '../config/database.php'; 

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// 1. Query Statistik Pendaftaran
$stat_pendaftaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status_pendaftaran = 'Disetujui' THEN 1 ELSE 0 END) as disetujui,
    SUM(CASE WHEN status_pendaftaran = 'Menunggu Verifikasi' THEN 1 ELSE 0 END) as menunggu,
    SUM(CASE WHEN status_pendaftaran = 'Ditolak' THEN 1 ELSE 0 END) as ditolak
    FROM pendaftaran"));

// 2. Query Statistik Pembayaran
$stat_pembayaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status_pembayaran = 'Lunas' THEN 1 ELSE 0 END) as lunas,
    SUM(CASE WHEN status_pembayaran = 'Menunggu Verifikasi' THEN 1 ELSE 0 END) as menunggu,
    SUM(nominal) as total_pendapatan
    FROM pembayaran WHERE status_pembayaran = 'Lunas'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }
        .nav-link { color: #666; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; }
        .nav-link:hover, .nav-link.active { background-color: #2d7a32; color: white !important; }
        
        .report-card { border: none; border-radius: 12px; margin-bottom: 1rem; border-left: 5px solid #2d7a32; }
        .btn-export-pdf { background-color: #e74c3c; color: white; border: none; }
        .btn-export-pdf:hover { background-color: #c0392b; color: white; }
        .btn-export-excel { background-color: #27ae60; color: white; border: none; }
        .btn-export-excel:hover { background-color: #219150; color: white; }
    </style>
</head>
<body>

    <?php include('../admin/sidebar.php'); ?>

    <div class="main-content">
        <header class="mb-4">
            <h3 class="fw-bold text-success">Laporan Sistem</h3>
            <p class="text-muted">Pantau data pendaftaran dan keuangan secara real-time.</p>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-file-alt text-success fs-4 me-3"></i>
                        <div>
                            <p class="text-success fw-bold mb-1">Total Pendaftaran</p>
                            <h2 class="fw-bold mb-2"><?= $stat_pendaftaran['total'] ?? 0 ?></h2>
                            <div class="small text-muted">
                                Disetujui: <?= $stat_pendaftaran['disetujui'] ?? 0 ?><br>
                                Menunggu: <?= $stat_pendaftaran['menunggu'] ?? 0 ?><br>
                                Ditolak: <?= $stat_pendaftaran['ditolak'] ?? 0 ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-wallet text-primary fs-4 me-3"></i>
                        <div>
                            <p class="text-primary fw-bold mb-1">Status Pembayaran</p>
                            <h2 class="fw-bold mb-2"><?= $stat_pembayaran['total'] ?? 0 ?></h2>
                            <div class="small text-muted">
                                Lunas: <?= $stat_pembayaran['lunas'] ?? 0 ?><br>
                                Menunggu: <?= $stat_pembayaran['menunggu'] ?? 0 ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-money-bill-wave text-warning fs-4 me-3"></i>
                        <div>
                            <p class="text-warning fw-bold mb-1">Total Pendapatan</p>
                            <h2 class="fw-bold mb-2">Rp <?= number_format($stat_pembayaran['total_pendapatan'] ?? 0, 0, ',', '.') ?></h2>
                            <div class="small text-muted">Berdasarkan pembayaran Lunas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
    <?php
    $reports = [
        ['title' => 'Laporan Semua Pendaftaran', 'desc' => 'Seluruh data siswa yang masuk ke sistem.', 'type' => 'all'],
        ['title' => 'Laporan Siswa Diterima', 'desc' => 'Data siswa dengan status pendaftaran Disetujui.', 'type' => 'diterima'],
        ['title' => 'Laporan Pembayaran', 'desc' => 'Rekapitulasi keuangan dari biaya administrasi.', 'type' => 'bayar']
    ];

    foreach ($reports as $r) : ?>
        <div class="col-12">
            <div class="card report-card shadow-sm p-3 mb-3 border-0 border-start border-success border-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-success mb-1"><?= $r['title'] ?></h6>
                        <p class="text-muted small mb-0"><?= $r['desc'] ?></p>
                    </div>
                    <a href="print_laporan.php?type=<?= $r['type'] ?>" target="_blank" class="btn btn-danger btn-sm px-4">
                        <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

        <footer class="mt-4">
            <div class="alert alert-light border-0 small text-muted">
                <strong>Catatan:</strong> Fitur ekspor akan mengambil data terbaru langsung dari database. Gunakan PDF untuk cetak fisik dan Excel untuk pengolahan data lanjut.
            </div>
        </footer>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
require_once '../config/database.php';

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'kepala') {
    header("Location: ../auth/login.php");
    exit;
}

/** * AMBIL DATA STATISTIK UNTUK LAPORAN
 */
// 1. Statistik Pendaftaran
$query_daftar = mysqli_query($conn, "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status_pendaftaran = 'Disetujui' THEN 1 ELSE 0 END) as disetujui,
    SUM(CASE WHEN status_pendaftaran = 'Menunggu' THEN 1 ELSE 0 END) as menunggu,
    SUM(CASE WHEN status_pendaftaran = 'Ditolak' THEN 1 ELSE 0 END) as ditolak
    FROM pendaftaran");
$stat_daftar = mysqli_fetch_assoc($query_daftar);

// 2. Statistik Pembayaran
$query_bayar = mysqli_query($conn, "SELECT 
    COUNT(*) as total_transaksi,
    SUM(CASE WHEN status_pembayaran = 'Lunas' THEN 1 ELSE 0 END) as terverifikasi,
    SUM(CASE WHEN status_pembayaran = 'Menunggu' THEN 1 ELSE 0 END) as menunggu_bayar,
    SUM(CASE WHEN status_pembayaran = 'Lunas' THEN nominal ELSE 0 END) as total_pendapatan
    FROM pembayaran");
$stat_bayar = mysqli_fetch_assoc($query_bayar);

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
        
        /* Dashboard Style Cards */
        .stat-card { border: none; border-radius: 15px; background: white; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .report-card { border: none; border-radius: 12px; background: white; margin-bottom: 1rem; transition: 0.2s; }
        .report-card:hover { background-color: #f1f8f4; }
        
        .btn-export-pdf { background-color: #2d7a32; color: white; border: none; transition: 0.3s; }
        .btn-export-pdf:hover { background-color: #1e5622; color: white; }
        .btn-export-excel { background-color: #198754; color: white; border: none; transition: 0.3s; }
        .btn-export-excel:hover { background-color: #146c43; color: white; }
        
        .icon-box { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .bg-light-success { background-color: #eaf5ea; color: #2d7a32; }
    </style>
</head>
<body>

    <?php include('../kepala/sidebar.php'); ?>

    <div class="main-content">
        <header class="mb-4">
            <h3 class="fw-bold text-success">Laporan Sistem</h3>
            <p class="text-muted small">Unduh data pendaftaran dan keuangan dalam format dokumen.</p>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box bg-light-success me-3">
                            <i class="fas fa-file-alt fs-4"></i>
                        </div>
                        <h6 class="fw-bold text-success mb-0">Total Pendaftaran</h6>
                    </div>
                    <h2 class="fw-bold mb-2"><?= $stat_daftar['total'] ?? 0 ?></h2>
                    <div class="row mt-3">
                        <div class="col-4 border-end">
                            <small class="text-muted d-block">Disetujui</small>
                            <span class="fw-bold text-success"><?= $stat_daftar['disetujui'] ?? 0 ?></span>
                        </div>
                        <div class="col-4 border-end">
                            <small class="text-muted d-block">Proses</small>
                            <span class="fw-bold text-warning"><?= $stat_daftar['menunggu'] ?? 0 ?></span>
                        </div>
                        <div class="col-4">
                            <small class="text-muted d-block">Ditolak</small>
                            <span class="fw-bold text-danger"><?= $stat_daftar['ditolak'] ?? 0 ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box bg-light-success me-3">
                            <i class="fas fa-wallet fs-4"></i>
                        </div>
                        <h6 class="fw-bold text-success mb-0">Status Pembayaran</h6>
                    </div>
                    <h2 class="fw-bold mb-2"><?= $stat_bayar['terverifikasi'] + $stat_bayar['menunggu_bayar'] ?></h2>
                    <div class="row mt-3">
                        <div class="col-6 border-end">
                            <small class="text-muted d-block">Lunas</small>
                            <span class="fw-bold text-success"><?= $stat_bayar['terverifikasi'] ?? 0 ?></span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Pending</small>
                            <span class="fw-bold text-warning"><?= $stat_bayar['menunggu_bayar'] ?? 0 ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-box bg-light-success me-3">
                            <i class="fas fa-chart-line fs-4"></i>
                        </div>
                        <h6 class="fw-bold text-success mb-0">Total Pendapatan</h6>
                    </div>
                    <h2 class="fw-bold mb-2">Rp <?= number_format($stat_bayar['total_pendapatan'] ?? 0, 0, ',', '.') ?></h2>
                    <p class="small text-muted mt-auto mb-0">*Akumulasi dari pembayaran berstatus Lunas</p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
    <h5 class="fw-bold text-success mb-4"><i class="fas fa-print me-2"></i>Cetak Laporan Resmi</h5>
    
    <div class="row g-3">
        <?php
        $reports = [
            ['title' => 'Laporan Semua Pendaftaran', 'desc' => 'Cetak seluruh data pendaftaran siswa tanpa filter.', 'file' => 'cetak_semua.php'],
            ['title' => 'Laporan Siswa Diterima', 'desc' => 'Cetak data siswa yang status pendaftarannya telah disetujui.', 'file' => 'cetak_diterima.php'],
            ['title' => 'Laporan Pembayaran', 'desc' => 'Cetak riwayat transaksi administrasi lunas.', 'file' => 'cetak_pembayaran.php']
        ];

        foreach ($reports as $r) : ?>
        <div class="col-12">
            <div class="report-card border p-3 shadow-none">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-1"><?= $r['title'] ?></h6>
                        <p class="text-muted small mb-0"><?= $r['desc'] ?></p>
                    </div>
                    <a href="<?= $r['file'] ?>" target="_blank" class="btn btn-export-pdf px-4">
                        <i class="fas fa-print me-2"></i>Cetak Laporan
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

        <footer class="mt-5 text-center p-3 border-top">
            <p class="text-muted small">
                <strong>Catatan:</strong> Laporan dalam format PDF akan terbuka di tab baru. Format Excel akan diunduh secara otomatis.
            </p>
        </footer>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
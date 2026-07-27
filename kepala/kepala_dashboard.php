<?php
session_start();
require_once '../config/database.php'; // Koneksi ke db_paudqu

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'kepala') {
    header("Location: ../auth/login.php");
    exit;
}

/** * LOGIKA AGREGASI DATA UNTUK KEPALA SEKOLAH
 * Mengambil semua statistik pendaftaran dan pembayaran
 */

// 1. Hitung Total Orang Tua (Role wali)
$res_ortu = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'wali'");
$total_ortu = mysqli_fetch_assoc($res_ortu)['total'] ?? 0;

// 2. Hitung Statistik Pendaftaran (Total, Pending, Disetujui, Ditolak)
$res_daftar = mysqli_query($conn, "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status_pendaftaran = 'Menunggu' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status_pendaftaran = 'Disetujui' THEN 1 ELSE 0 END) as disetujui,
    SUM(CASE WHEN status_pendaftaran = 'Ditolak' THEN 1 ELSE 0 END) as ditolak
    FROM pendaftaran");
$stat_daftar = mysqli_fetch_assoc($res_daftar);

// 3. Hitung Statistik Pembayaran (Pending dan Total Uang Lunas)
$res_bayar = mysqli_query($conn, "SELECT 
    SUM(CASE WHEN status_pembayaran = 'Menunggu' THEN 1 ELSE 0 END) as pending_bayar,
    SUM(CASE WHEN status_pembayaran = 'Lunas' THEN 1 ELSE 0 END) as lunas_count,
    SUM(CASE WHEN status_pembayaran = 'Lunas' THEN nominal ELSE 0 END) as total_duit
    FROM pembayaran");
$stat_bayar = mysqli_fetch_assoc($res_bayar);

// Default nilai jika database masih kosong
$total_pendaftaran = $stat_daftar['total'] ?? 0;
$pendaftaran_pending = $stat_daftar['pending'] ?? 0;
$pendaftaran_disetujui = $stat_daftar['disetujui'] ?? 0;
$pendaftaran_ditolak = $stat_daftar['ditolak'] ?? 0;
$pembayaran_pending = $stat_bayar['pending_bayar'] ?? 0;
$pembayaran_lunas_count = $stat_bayar['lunas_count'] ?? 0;
$total_pendapatan = $stat_bayar['total_duit'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala - PAUDQU Baiturrohman</title>
    
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }
        .nav-link { color: #666; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; }
        .nav-link:hover, .nav-link.active { background-color: #2d7a32; color: white !important; }
        .stat-card { border: none; border-radius: 15px; transition: transform 0.3s ease; background: white; }
        .stat-card:hover { transform: translateY(-5px); }
        .border-success-custom { border-start: 4px solid #2d7a32 !important; }
        .border-danger-custom { border-start: 4px solid #dc3545 !important; }
    </style>
</head>
<body>

    <?php include('../kepala/sidebar.php'); ?>

    <div class="main-content">
        <header class="mb-4">
            <h3 class="fw-bold text-success">Dashboard Kepala</h3>
            <p class="text-muted small">Ringkasan data sistem PPDB hari ini (Real-time).</p>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-users text-success fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Total Orang Tua</p>
                        </div>
                        <h2 class="fw-bold text-success"><?= $total_ortu ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-file-invoice text-success fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Total Pendaftaran</p>
                        </div>
                        <h2 class="fw-bold text-success"><?= $total_pendaftaran ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-clock text-warning fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Pendaftaran Pending</p>
                        </div>
                        <h2 class="fw-bold text-warning"><?= $pendaftaran_pending ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-hand-holding-usd text-warning fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Pembayaran Pending</p>
                        </div>
                        <h2 class="fw-bold text-warning"><?= $pembayaran_pending ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3 border-success-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-muted small mb-0 fw-bold">Pendaftaran Disetujui</p>
                        <h4 class="fw-bold text-success mb-0"><?= $pendaftaran_disetujui ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3 border-success-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-muted small mb-0 fw-bold">Pembayaran Verif (Lunas)</p>
                        <h4 class="fw-bold text-success mb-0"><?= $pembayaran_lunas_count ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3 border-danger-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-muted small mb-0 fw-bold">Pendaftaran Ditolak</p>
                        <h4 class="fw-bold text-danger mb-0"><?= $pendaftaran_ditolak ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
            <h5 class="fw-bold text-success mb-4"><i class="fas fa-info-circle me-2"></i>Informasi Cepat</h5>
            <div class="list-group list-group-flush">
                <div class="list-group-item d-flex justify-content-between align-items-center bg-light rounded-3 mb-2 px-3 border-0">
                    <span class="text-secondary">Periode Pendaftaran</span>
                    <span class="fw-bold text-dark">1 Juni - 30 Juli 2026</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center bg-light rounded-3 mb-2 px-3 border-0">
                    <span class="text-secondary">Biaya Administrasi</span>
                    <span class="fw-bold text-success">Rp 100.000</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center bg-light rounded-3 px-3 border-0">
                    <span class="text-secondary">Total Pendapatan (Lunas)</span>
                    <span class="fw-bold text-success">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>

        <?php 
            if(file_exists('../kepala/catatan.php')) {
                include('../kepala/catatan.php');
            }
        ?>

    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
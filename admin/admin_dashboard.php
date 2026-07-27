<?php
session_start();

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PAUDQU Baiturrohman</title>
    
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }
        .nav-link { color: #666; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #2d7a32; color: white !important; }
        .stat-card { border: none; border-radius: 15px; transition: transform 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

    <?php include('../admin/sidebar.php'); ?>

    <div class="main-content">
        <header class="mb-4">
            <h3 class="fw-bold text-success">Dashboard Admin</h3>
            <p class="text-muted small">Ringkasan data sistem PPDB hari ini.</p>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-users text-success fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Total Orang Tua</p>
                        </div>
                        <h2 class="fw-bold text-success">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-file-invoice text-success fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Total Pendaftaran</p>
                        </div>
                        <h2 class="fw-bold text-success">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-clock text-warning fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Pendaftaran Pending</p>
                        </div>
                        <h2 class="fw-bold text-warning">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-hand-holding-usd text-warning fs-4"></i>
                            <p class="text-muted small mb-0 mt-2">Pembayaran Pending</p>
                        </div>
                        <h2 class="fw-bold text-warning">0</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3 border-start border-success border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-muted small mb-0 fw-bold">Pendaftaran Disetujui</p>
                        <h4 class="fw-bold text-success mb-0">0</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3 border-start border-success border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-muted small mb-0 fw-bold">Pembayaran Verif</p>
                        <h4 class="fw-bold text-success mb-0">0</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3 border-start border-danger border-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="text-muted small mb-0 fw-bold">Pendaftaran Ditolak</p>
                        <h4 class="fw-bold text-danger mb-0">0</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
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
                    <span class="fw-bold text-success">Rp 0</span>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
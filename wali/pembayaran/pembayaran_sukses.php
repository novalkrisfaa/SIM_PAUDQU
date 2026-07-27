<?php
session_start();
require_once('../../config/database.php');

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Terkirim - PAUDQU Baiturrohman</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">


    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 40px; display: flex; align-items: center; justify-content: center; min-height: 90vh; }
        
        .finish-card { 
            border: none; 
            border-radius: 20px; 
            background: white; 
            text-align: center; 
            max-width: 800px; /* Dibuat lebih lebar sesuai permintaanmu */
            width: 100%; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .icon-circle {
            width: 100px;
            height: 100px;
            background: #e8f5e9;
            color: #2e7d32;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            margin: 0 auto 30px;
        }

        .status-badge {
            background-color: #fff3cd;
            color: #856404;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 20px;
        }

        .btn-dashboard {
            background-color: #2e7d32;
            border: none;
            border-radius: 10px;
            padding: 15px 40px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-dashboard:hover {
            background-color: #1b5e20;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<!-- SIDEBAR MENU -->
<div class="sidebar-wali d-flex flex-column">
    <!-- Logo -->
    <div class="sidebar-header text-center">
        <img src="../../assets/logoPaudqu.png" width="55" class="mb-2">
        <div class="fw-bold text-success">PAUDQU</div>
        <small class="text-muted">Baiturrohman</small>
    </div>

    <!-- Menu -->
    <nav class="sidebar-menu flex-grow-1">
        <a href="../wali_dashboard.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == '../wali_dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>

        <a href="../form/data_anak.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'form/data_anak.php' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i>
            <span>Form Pendaftaran</span>
        </a>

        <a href="../dokumen/upload_dokumen.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'dokumen/upload_dokumen.php' ? 'active' : '' ?>">
            <i class="fas fa-upload"></i>
            <span>Upload Dokumen</span>
        </a>

        <a href="pembayaran/pembayaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'pembayaran/pembayaran.php' ? 'active' : '' ?>">
            <i class="fas fa-credit-card"></i>
            <span>Pembayaran</span>
        </a>

        <a href="../status_pendaftaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'status_pendaftaran.php' ? 'active' : '' ?>">
            <i class="fas fa-check-square"></i>
            <span>Status Pendaftaran</span>
        </a>

        <a href="../status_pembayaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'status_pembayaran.php' ? 'active' : '' ?>">
            <i class="fas fa-dollar-sign"></i>
            <span>Status Pembayaran</span>
        </a>

        <a href="../profil.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : '' ?>">
            <i class="fas fa-user"></i>
            <span>Profil</span>
        </a>
    </nav>

    <!-- Logout -->
    <div class="sidebar-footer">
        <a href="../auth/logout.php" class="btn btn-danger w-100 rounded-3 py-2">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar
        </a>
    </div>
</div>
<!-- SIDEBAR SELESAI -->

<div class="main-content">
    <div class="card finish-card p-5">
        <div class="icon-circle">
            <i class="fas fa-paper-plane"></i>
        </div>
        
        <h2 class="fw-bold mb-2" style="color: #2e7d32;">Pendaftaran Berhasil Terkirim!</h2>
        <div class="status-badge">
            <i class="fas fa-clock me-2"></i> Menunggu Verifikasi Pembayaran
        </div>

        <p class="text-muted mb-4 mx-auto" style="max-width: 600px;">
            Halo <strong><?= $_SESSION['nama']; ?></strong>, bukti pembayaran Anda telah berhasil kami terima. 
            Tim administrasi PAUDQU Baiturrohman akan melakukan verifikasi berkas dan pembayaran Anda dalam <strong>1-3 hari kerja</strong>.
        </p>

        <div class="alert alert-info border-0 mt-2 mb-4" style="background-color: #f0f7f1; color: #3c763d; border-radius: 12px;">
            <small><i class="fas fa-info-circle me-2"></i> Anda akan menerima notifikasi melalui WhatsApp atau bisa cek berkala di menu <strong>Status Pendaftaran</strong>.</small>
        </div>

        <hr class="my-4 opacity-25">

        <div class="d-flex justify-content-center gap-3">
            <a href="../wali_dashboard.php" class="btn btn-outline-secondary px-4" style="border-radius: 10px;">
                Ke Dashboard
            </a>
            <a href="../status_pembayaran.php" class="btn btn-dashboard text-white shadow-sm">
                Cek Status Pembayaran <i class="fas fa-chevron-right ms-2"></i>
            </a>
        </div>
    </div>
</div>

<script src="../../js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
require_once('../../config/database.php');

// Proteksi Halaman - Sesuaikan dengan role wali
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
    <title>Upload Berhasil - PAUDQU Baiturrohman</title>
    <link rel="stylesheet" href="../../style.css"> 
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        /* Pastikan margin-left sama dengan lebar sidebar kamu */
        .main-content { margin-left: 250px; padding: 40px; display: flex; align-items: center; justify-content: center; min-height: 90vh; }
        .success-card { border: none; border-radius: 20px; background: white; text-align: center; max-width: 600px; width: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important; }
        .icon-box {
            width: 80px; height: 80px; background: #e8f5e9; color: #2d7a32;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 40px; margin: 0 auto 20px;
        }
        .btn-lanjut { background-color: #2d7a32; border: none; border-radius: 10px; transition: 0.3s; }
        .btn-lanjut:hover { background-color: #215d25; transform: translateY(-2px); }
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
        <a href="../../wali_dashboard.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == '../wali_dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>

        <a href="../form/data_anak.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'form/data_anak.php' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i>
            <span>Form Pendaftaran</span>
        </a>

        <a href="/dokumen/upload_dokumen.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'dokumen/upload_dokumen.php' ? 'active' : '' ?>">
            <i class="fas fa-upload"></i>
            <span>Upload Dokumen</span>
        </a>

        <a href="../pembayaran/pembayaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'pembayaran/pembayaran.php' ? 'active' : '' ?>">
            <i class="fas fa-credit-card"></i>
            <span>Pembayaran</span>
        </a>

        <a href="../../status_pendaftaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'status_pendaftaran.php' ? 'active' : '' ?>">
            <i class="fas fa-check-square"></i>
            <span>Status Pendaftaran</span>
        </a>

        <a href="../../status_pembayaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'status_pembayaran.php' ? 'active' : '' ?>">
            <i class="fas fa-dollar-sign"></i>
            <span>Status Pembayaran</span>
        </a>

        <a href="../../profil.php"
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
    <div class="card success-card p-5">
        <div class="icon-box">
            <i class="fas fa-check-circle"></i>
        </div>
        <h3 class="fw-bold text-success mb-3">Dokumen Berhasil Terupload!</h3>
        <p class="text-muted mb-4">
            Halo <strong><?php echo $_SESSION['nama']; ?></strong>, dokumen persyaratan Anda sudah kami terima dan simpan dengan aman. 
            Silahkan lanjut ke langkah berikutnya untuk melengkapi berkas administrasi.
        </p>
        <hr class="mb-4 opacity-25">
        <div class="d-grid">
            <a href="../pembayaran/pembayaran.php" class="btn btn-success py-3 fw-bold btn-lanjut shadow-sm text-white">
                Lanjut ke Pembayaran <i class="fas fa-arrow-right ms-2"></i>
            </a>
            <p class="mt-3 small text-muted">Sistem mendeteksi Anda telah mengupload dokumen, akses upload otomatis dikunci untuk keamanan data.</p>
        </div>
    </div>
</div>

<script src="../../js/bootstrap.bundle.min.js"></script>
</body>
</html>
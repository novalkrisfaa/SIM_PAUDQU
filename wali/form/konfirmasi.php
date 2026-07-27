<?php
session_start();

require_once('../../config/database.php');

// DEBUGGING: Aktifkan ini jika masih error untuk melihat isi session
// print_r($_SESSION); die(); 

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../login.php");
    exit;
}

// Ambil ID dari session
$id_user = $_SESSION['id'] ?? null; 

// Cek apakah user sudah terdaftar di database (mencegah double input)
$check = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user'");

if (mysqli_num_rows($check) == 0) {
    // EKSEKUSI INSERT
    $s1 = $_SESSION['pendaftaran']['step1'];
    $s2 = $_SESSION['pendaftaran']['step2'];

    $query = "INSERT INTO pendaftaran (
        id_user, nama_anak, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, program,
        nama_ayah, telp_ayah, pekerjaan_ayah, nama_ibu, telp_ibu, pekerjaan_ibu, status_pendaftaran
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "issssssssssss", 
        $id_user, $s1['nama_anak'], $s1['tempat_lahir'], $s1['tanggal_lahir'], 
        $s1['jenis_kelamin'], $s1['alamat'], $s1['program'],
        $s2['nama_ayah'], $s2['telp_ayah'], $s2['pekerjaan_ayah'],
        $s2['nama_ibu'], $s2['telp_ibu'], $s2['pekerjaan_ibu']
    );

    if (mysqli_stmt_execute($stmt)) {
        // Hapus session pendaftaran (tapi JANGAN hapus session login/id/nama)
        unset($_SESSION['pendaftaran']);
        // Refresh halaman agar data_pendaftaran terisi dari query SELECT di bawah
        header("Location: konfirmasi.php?status=success");
        exit;
    } else {
        die("Gagal simpan: " . mysqli_error($conn));
    }
}

// Ambil data terbaru untuk ditampilkan di UI
$res = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id_user = '$id_user'");
$data_pendaftaran = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - PAUDQU Baiturrohman</title>

    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">

    <style>
        body { background-color: #f8f9fa; }
        .main-content { margin-left: 250px; padding: 30px; }
        
        .step-container { display: flex; align-items: center; justify-content: center; gap: 20px; margin-bottom: 40px; }
        .step-item { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #2d7a32; font-weight: 600; }
        .step-number { 
            width: 32px; height: 32px; border-radius: 50%; 
            background: #2d7a32; color: white; 
            display: flex; align-items: center; justify-content: center; font-weight: bold;
        }

        .success-card { border: none; border-radius: 20px; background: white; text-align: center; }
        .icon-box {
            width: 80px; height: 80px; background: #d4edda; color: #28a745;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 40px; margin: 0 auto 20px;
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

        <a href="form/data_anak.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'form/data_anak.php' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i>
            <span>Form Pendaftaran</span>
        </a>

        <a href="../dokumen/upload_dokumen.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'dokumen/upload_dokumen.php' ? 'active' : '' ?>">
            <i class="fas fa-upload"></i>
            <span>Upload Dokumen</span>
        </a>

        <a href="../pembayaran/pembayaran.php"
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

        <a href="profil.php"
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
    <div class="step-container">
        <div class="step-item"><span class="step-number"><i class="fas fa-check"></i></span> Data Anak</div>
        <i class="fas fa-chevron-right text-success mx-2"></i>
        <div class="step-item"><span class="step-number"><i class="fas fa-check"></i></span> Data Orang Tua</div>
        <i class="fas fa-chevron-right text-success mx-2"></i>
        <div class="step-item"><span class="step-number"><i class="fas fa-check"></i></span> Selesai</div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card success-card shadow-sm p-5">
                <div class="icon-box">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3 class="fw-bold text-success mb-3">Pendaftaran Berhasil!</h3>
                <p class="text-muted mb-4">
                    Halo <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong>, formulir pendaftaran Anda telah kami terima.
                    Silahkan lanjut ke langkah berikutnya untuk melengkapi berkas administrasi.
                </p>
                <hr class="mb-4 opacity-25">
                <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                    <a href="../wali_dashboard.php" class="btn btn-light px-4 py-2 fw-bold border">Ke Dashboard</a>
                    <a href="../dokumen/upload_dokumen.php" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
                        Lanjut Upload Dokumen <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../../js/bootstrap.bundle.min.js"></script>
</body>
</html>
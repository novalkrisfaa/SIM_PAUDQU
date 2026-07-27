<?php
session_start();
require_once '../config/database.php'; // Pastikan path ini benar sesuai file koneksi kamu

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id'];
$nama = $_SESSION['nama'] ?? 'Orang Tua';

/** * LOGIKA PROGRESS REALTIME
 * 1. Cek Form Pendaftaran (Data Anak)
 * 2. Cek Dokumen (Misal: KK/Akte)
 * 3. Cek Pembayaran
 */

$progress = 0;
$has_pendaftaran = false;

// 1. Cek Data Pendaftaran
$query_daftar = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user'");
if (mysqli_num_rows($query_daftar) > 0) {
    $progress = 33; 
    $has_pendaftaran = true;
    $data_pendaftaran = mysqli_fetch_assoc($query_daftar);
    $id_daftar = $data_pendaftaran['id_pendaftaran'];

    // 2. Cek Dokumen (Tabel: dokumen_pendaftaran)
    // Menghitung jumlah dokumen yang sudah diunggah untuk id_pendaftaran ini
    $query_dokumen = mysqli_query($conn, "SELECT COUNT(*) as total FROM dokumen_pendaftaran WHERE id_pendaftaran = '$id_daftar' AND jenis_dokumen IN ('kk', 'akta')");
    $data_doc = mysqli_fetch_assoc($query_dokumen);
    
    // Syarat naik progres: Jika KK dan Akta (2 dokumen) sudah ada
    if ($data_doc['total'] >= 2) {
        $progress = 66; 
    }

    // 3. Cek Pembayaran (Tabel: pembayaran)
    $query_bayar = mysqli_query($conn, "SELECT id_pembayaran FROM pembayaran WHERE id_pendaftaran = '$id_daftar' AND status_pembayaran = 'Lunas'");
    if (mysqli_num_rows($query_bayar) > 0) {
        $progress = 100; 
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Wali Murid - PAUDQU Baiturrohman</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">

    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }

        .progress { height: 12px; border-radius: 10px; background-color: #e9ecef; }
        .progress-bar { 
            background-color: #2d7a32; 
            transition: width 0.6s ease; /* Biar ada animasi geraknya */
        }
        .menu-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            cursor: pointer;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            background-color: #f1f8f4;
        }
        .menu-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #2d7a32;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<?php include('wali_sidebar.php'); ?>

<div class="main-content">

    <!-- Header -->
    <header class="mb-4">
        <h3 class="fw-bold text-success">Dashboard Orang Tua</h3>
        <p class="text-muted">Selamat datang, <b><?= $nama ?></b></p>
    </header>

    <!-- Progress Pendaftaran -->
    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
        <h6 class="fw-bold text-success mb-2">Progress Pendaftaran</h6>
        <small class="text-muted">Kelengkapan</small>
        <div class="progress mt-2">
            <div class="progress-bar" style="width: <?= $progress ?>%">
                <?= $progress ?>%
            </div>
        </div>
        <small class="text-muted d-block mt-2">
            Lengkapi data pendaftaran untuk melanjutkan proses
        </small>
    </div>

    <!-- Menu Utama -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="form/data_anak.php" class="text-decoration-none text-dark">
                <div class="card menu-card shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="menu-icon"><i class="fas fa-file-alt"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">Form Pendaftaran</h6>
                            <small class="text-muted">Isi data calon siswa</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="dokumen/upload_dokumen.php" class="text-decoration-none text-dark">
                <div class="card menu-card shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="menu-icon"><i class="fas fa-upload"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">Upload Dokumen</h6>
                            <small class="text-muted">Unggah berkas persyaratan</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="pembayaran/pembayaran.php" class="text-decoration-none text-dark">
                <div class="card menu-card shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="menu-icon"><i class="fas fa-wallet"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">Pembayaran</h6>
                            <small class="text-muted">Bayar biaya administrasi</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="status_pendaftaran.php" class="text-decoration-none text-dark">
                <div class="card menu-card shadow-sm p-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="menu-icon"><i class="fas fa-check-circle"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">Status</h6>
                            <small class="text-muted">Cek status pendaftaran</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Belum Ada Pendaftaran -->
    <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 15px;">
        <i class="fas fa-exclamation-circle text-success fs-1 mb-3"></i>
        <h5 class="fw-bold text-success">Belum Ada Pendaftaran</h5>
        <p class="text-muted">
            Mulai dengan mengisi form pendaftaran untuk mendaftarkan anak Anda
        </p>
        <a href="form_pendaftaran.php" class="btn btn-success rounded-pill px-4">
            Isi Form Pendaftaran
        </a>
    </div>

</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>

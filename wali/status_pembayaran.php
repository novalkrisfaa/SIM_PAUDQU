<?php
session_start();
require_once('../config/database.php');

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../../login.php");
    exit;
}

$id_user = $_SESSION['id'];

// 1. Ambil Data Pendaftaran & Nama Anak
$query_pd = mysqli_query($conn, "SELECT id_pendaftaran, nama_anak, program FROM pendaftaran WHERE id_user = '$id_user'");
$data_pd = mysqli_fetch_assoc($query_pd);

if (!$data_pd) {
    header("Location: ../form/data_anak.php");
    exit;
}

$id_pendaftaran = $data_pd['id_pendaftaran'];

// 2. Ambil Data Pembayaran Terakhir
$query_byr = mysqli_query($conn, "SELECT status_pembayaran, tanggal_bayar FROM pembayaran WHERE id_pendaftaran = '$id_pendaftaran' ORDER BY id_pembayaran DESC LIMIT 1");
$data_byr = mysqli_fetch_assoc($query_byr);

// Tentukan Status (Default jika belum ada data di tabel pembayaran)
$status = $data_byr ? $data_byr['status_pembayaran'] : 'Belum Lunas';
$bg_status = ($status == 'Lunas') ? 'bg-success text-white' : (($status == 'Menunggu Verifikasi') ? 'bg-warning text-dark' : 'bg-secondary text-white');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-bottom: 20px; }
        .status-box { background: #eee; padding: 15px; border-radius: 10px; display: inline-block; min-width: 150px; }
        .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f1f1f1; }
        .detail-row:last-child { border-bottom: none; }
        .bank-card { border: 1px solid #d4edda; border-radius: 10px; padding: 20px; background-color: #fff; }
        
        @media (max-width: 992px) { .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>

<?php include('wali_sidebar.php'); ?>

<div class="main-content">
    <h3 class="fw-bold mb-4" style="color: #4b8a5f;">Status Pembayaran</h3>

    <div class="card card-custom p-4">
        <h6 class="fw-bold text-muted mb-3">Status Pembayaran</h6>
        <div class="status-box <?= $bg_status ?> text-center fw-bold">
            <?= $status ?>
        </div>
    </div>

    <div class="card card-custom p-4">
        <h6 class="fw-bold mb-4"><i class="fas fa-file-invoice-dollar me-2 text-success"></i> Detail Pembayaran</h6>
        
        <div class="detail-row">
            <span class="text-muted">Biaya Administrasi</span>
            <span class="fw-bold text-success">Rp 100.000</span>
        </div>
        <div class="detail-row">
            <span class="text-muted">Nama Siswa</span>
            <span class="fw-bold"><?= $data_pd['nama_anak'] ?></span>
        </div>
        <div class="detail-row">
            <span class="text-muted">Program</span>
            <span class="fw-bold"><?= $data_pd['program'] ?></span>
        </div>
        <?php if($data_byr): ?>
        <div class="detail-row">
            <span class="text-muted">Tanggal Upload Bukti</span>
            <span class="fw-bold"><?= date('d F Y', strtotime($data_byr['tanggal_bayar'])) ?></span>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($status == 'Belum Lunas'): ?>
        <div class="alert alert-warning border-0 p-3 shadow-sm" style="border-radius: 10px;">
            <i class="fas fa-exclamation-triangle me-2"></i> Anda belum mengupload bukti pembayaran. Silakan upload bukti transfer pada menu <a href="pembayaran/pembayaran.php" class="fw-bold text-dark">Pembayaran</a>.
        </div>
    <?php elseif ($status == 'Menunggu Verifikasi'): ?>
        <div class="alert alert-info border-0 p-3 shadow-sm" style="border-radius: 10px; background-color: #e3f2fd; color: #0d47a1;">
            <i class="fas fa-info-circle me-2"></i> Bukti pembayaran Anda sedang diproses oleh Admin. Mohon tunggu maksimal 3 hari kerja.
        </div>
    <?php endif; ?>

    <div class="card card-custom p-4">
        <h6 class="fw-bold mb-3">Informasi Rekening</h6>
        <div class="bank-card">
            <p class="mb-1 fw-bold">Transfer ke:</p>
            <p class="mb-1">Bank: <strong>Bank Syariah Indonesia (BSI)</strong></p>
            <p class="mb-1">No. Rekening: <strong>1234567890</strong></p>
            <p class="mb-0">Atas Nama: <strong>PAUDQU Baiturrohman</strong></p>
        </div>
    </div>
</div>

</body>
</html>
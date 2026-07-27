<?php
session_start();
include '../config/database.php'; 

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil ID Pendaftaran dari URL
if (!isset($_GET['id'])) {
    header("Location: data_siswa.php");
    exit;
}

$id_pendaftaran = mysqli_real_escape_string($conn, $_GET['id']);

// Query ambil data lengkap santri
$query = "SELECT * FROM pendaftaran WHERE id_pendaftaran = '$id_pendaftaran'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data_siswa.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Santri - <?= htmlspecialchars($data['nama_anak']); ?></title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 40px; }
        .card-detail { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .section-title { color: #2d7a32; font-weight: 700; border-left: 5px solid #2d7a32; padding-left: 15px; margin-bottom: 20px; margin-top: 30px; }
        .info-box { background-color: #f8f9fa; border-radius: 10px; padding: 20px; margin-bottom: 15px; }
        .label-text { font-weight: 600; color: #555; width: 200px; display: inline-block; }
        .value-text { color: #333; }
        @media print {
            .sidebar, .btn-print, .btn-back { display: none !important; }
            .main-content { margin-left: 0; padding: 0; }
            .card-detail { box-shadow: none; }
        }
    </style>
</head>
<body>

    <?php include('../admin/sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="data_siswa.php" class="btn btn-light btn-back"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
            <button onclick="window.print()" class="btn btn-success btn-print"><i class="fas fa-print me-2"></i>Cetak Detail</button>
        </div>

        <div class="card card-detail p-5 bg-white">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-success">Formulir Detail Pendaftaran</h2>
                <p class="text-muted">PAUDQU Baiturrohman - Tahun Ajaran 2025/2026</p>
                <hr>
            </div>

            <h5 class="section-title">DATA SISWA</h5>
            <div class="info-box">
                <div class="mb-2"><span class="label-text">Nama Lengkap</span><span class="value-text">: <?= htmlspecialchars($data['nama_anak']); ?></span></div>
                <div class="mb-2"><span class="label-text">Tempat, Tgl Lahir</span><span class="value-text">: <?= htmlspecialchars($data['tempat_lahir'] . ', ' . $data['tanggal_lahir']); ?></span></div>
                <div class="mb-2"><span class="label-text">Jenis Kelamin</span><span class="value-text">: <?= htmlspecialchars($data['jenis_kelamin']); ?></span></div>
                <div class="mb-2"><span class="label-text">Alamat</span><span class="value-text">: <?= htmlspecialchars($data['alamat']); ?></span></div>
                <div class="mb-2"><span class="label-text">Program Pilihan</span><span class="value-text">: <span class="badge bg-success"><?= htmlspecialchars($data['program']); ?></span></span></div>
            </div>

            <h5 class="section-title">DATA ORANG TUA</h5>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box h-100">
                        <p class="fw-bold text-success border-bottom pb-2">Data Ayah</p>
                        <div class="mb-2"><span class="label-text" style="width: 120px;">Nama</span><span class="value-text">: <?= htmlspecialchars($data['nama_ayah']); ?></span></div>
                        <div class="mb-2"><span class="label-text" style="width: 120px;">Telepon</span><span class="value-text">: <?= htmlspecialchars($data['telp_ayah']); ?></span></div>
                        <div class="mb-2"><span class="label-text" style="width: 120px;">Pekerjaan</span><span class="value-text">: <?= htmlspecialchars($data['pekerjaan_ayah']); ?></span></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box h-100">
                        <p class="fw-bold text-success border-bottom pb-2">Data Ibu</p>
                        <div class="mb-2"><span class="label-text" style="width: 120px;">Nama</span><span class="value-text">: <?= htmlspecialchars($data['nama_ibu']); ?></span></div>
                        <div class="mb-2"><span class="label-text" style="width: 120px;">Telepon</span><span class="value-text">: <?= htmlspecialchars($data['telp_ibu']); ?></span></div>
                        <div class="mb-2"><span class="label-text" style="width: 120px;">Pekerjaan</span><span class="value-text">: <?= htmlspecialchars($data['pekerjaan_ibu']); ?></span></div>
                    </div>
                </div>
            </div>

            <h5 class="section-title">STATUS</h5>
            <div class="info-box">
                <div class="d-flex align-items-center">
                    <span class="label-text">Status Saat Ini</span>
                    <?php 
                        $status = $data['status_pendaftaran'];
                        $badge = ($status == 'Diterima') ? 'bg-success' : (($status == 'Ditolak') ? 'bg-danger' : 'bg-warning text-dark');
                    ?>
                    <span class="badge <?= $badge ?> px-4 py-2 fs-6"><?= $status; ?></span>
                </div>
                <p class="small text-muted mt-3 mb-0 italic">* Terdaftar pada: <?= date('d F Y, H:i', strtotime($data['tanggal_daftar'])); ?> WIB</p>
            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
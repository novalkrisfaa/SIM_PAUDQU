<?php
session_start();
require_once('../../config/database.php');

// 1. Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../../login.php");
    exit;
}

$id_user = $_SESSION['id'];

// 2. Ambil ID Pendaftaran
$query_pendaftaran = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user'");
$data_pendaftaran = mysqli_fetch_assoc($query_pendaftaran);

if (!$data_pendaftaran) {
    header("Location: ../form/data_anak.php");
    exit;
}

$id_pendaftaran = $data_pendaftaran['id_pendaftaran'];

// 3. LOGIKA TAMBAHAN: Cek status pembayaran
// Jika sudah ada record di tabel pembayaran, langsung redirect ke halaman sukses
$cek_pembayaran = mysqli_query($conn, "SELECT id_pembayaran FROM pembayaran WHERE id_pendaftaran = '$id_pendaftaran'");

if (mysqli_num_rows($cek_pembayaran) > 0) {
    header("Location: pembayaran_sukses.php");
    exit;
}

// Jika belum ada data pembayaran, tampilkan form pembayaran di bawah ini...
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - PAUDQU Baiturrohman</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">

    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 40px; }
        .info-card { border: 1px solid #eee; border-radius: 10px; background: white; }
        .price-tag { background-color: #f5f5f5; border-radius: 8px; padding: 20px; }
        .bank-info { border: 1.5px solid #81c784; border-radius: 8px; padding: 15px; }
        
        /* Area Upload Lebar & Gepeng */
        .upload-area { 
            border: 2px dashed #81c784; 
            border-radius: 10px; 
            position: relative; 
            cursor: pointer; 
            background: #fff;
            width: 100%;
        }
        .upload-area input[type="file"] { position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer; }
        
        /* Box Orange */
        .note-card { background-color: #f9a825; border: none; border-radius: 8px; color: #000; width: 100%; }
        .btn-success-custom { background-color: #2e7d32; border: none; border-radius: 8px; padding: 12px 30px; font-weight: 600; }
    </style>
</head>
<body>

<?php include('../wali_sidebar.php'); ?>

<div class="main-content">
    <header class="mb-4">
        <h3 class="fw-bold" style="color: #4b8a5f;">Pembayaran</h3>
        <p class="text-muted">Lakukan pembayaran dan upload bukti transfer</p>
    </header>

    <div class="row">
        <div class="col-lg-12">
            <form action="proses_pembayaran.php" method="POST" enctype="multipart/form-data">
                
                <div class="card info-card mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-4" style="color: #4b8a5f;"><i class="far fa-credit-card me-2"></i> Informasi Pembayaran</h6>
                        <div class="price-tag mb-4">
                            <p class="fw-bold text-muted small">Biaya Administrasi Pendaftaran</p>
                            <h2 style="color: #4b8a5f; font-weight: 700;">Rp 100.000</h2>
                            <p class="text-muted small">Biaya ini dibayarkan satu kali saat pendaftaran</p>
                        </div>
                        <div class="bank-info">
                            <p class="fw-bold mb-2 small text-dark">Transfer ke Rekening:</p>
                            <p class="mb-1 small">Bank: <strong>Bank Syariah Indonesia (BSI)</strong></p>
                            <p class="mb-1 small">No. Rekening: <strong>1234567890</strong></p>
                            <p class="mb-0 small">Atas Nama: <strong>PAUDQU Baiturrohman</strong></p>
                        </div>
                    </div>
                </div>

                <div class="card info-card mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color: #4b8a5f;">Upload Bukti Pembayaran</h6>
                        <div class="upload-area py-4 text-center">
                            <input type="file" name="bukti_transfer" required onchange="previewFile(this)">
                            <i class="fas fa-upload mb-2" style="font-size: 1.5rem; color: #81c784;"></i>
                            <p class="mb-0 fw-bold small">Klik untuk upload bukti transfer</p>
                            <p class="text-muted small">PDF, JPG, atau PNG (Maks. 2MB)</p>
                            <div id="file-name" class="mt-2 fw-bold text-success small"></div>
                        </div>
                    </div>
                </div>

                <div class="card note-card p-4 mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <span class="fw-bold">Catatan Penting:</span>
                    </div>
                    <ul class="mb-0 small ps-4">
                        <li>Pastikan bukti transfer yang diupload jelas dan dapat dibaca</li>
                        <li>Sertakan tanggal dan nominal transfer pada bukti</li>
                        <li>Verifikasi pembayaran akan dilakukan maksimal 3 hari kerja</li>
                        <li>Status pembayaran dapat dicek di menu Status Pembayaran</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="upload_sukses.php" class="text-decoration-none text-muted fw-bold small">Kembali</a>
                    <button type="submit" name="submit_bayar" class="btn btn-success-custom text-white shadow-sm">
                        Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewFile(input) {
        if (input.files && input.files[0]) {
            document.getElementById('file-name').innerText = "Terpilih: " + input.files[0].name;
        }
    }
</script>
</body>
</html>
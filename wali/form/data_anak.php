<?php
session_start();
require_once('../../config/database.php'); // Koneksi dulu
require_once('../../config/cek_status_pendaftaran.php');     // BARU CEK STATUSNYA

// Proteksi Login
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id'];

// --- LOGIKA CEK PENDAFTARAN ---
$check = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user'");
if (mysqli_num_rows($check) > 0) {
    header("Location: konfirmasi.php"); // Atau ke dashboard jika mau
    exit;
}
// ------------------------------

$data_anak = $_SESSION['pendaftaran']['step1'] ?? [];
$nama = $_SESSION['nama'] ?? 'Orang Tua';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran - PAUDQU Baiturrohman</title>

    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">

    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; z-index: 1000; }
        .main-content { margin-left: 250px; padding: 30px; }
        
        /* Stepper Style - Diubah ke tengah */
        .step-container { 
            display: flex; 
            align-items: center; 
            justify-content: center; /* Membuat step berada di tengah */
            gap: 20px; 
            margin-bottom: 40px; 
        }
        .step-item { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #888; font-weight: 500; }
        .step-number { 
            width: 32px; 
            height: 32px; 
            border-radius: 50%; 
            background: #cbd5e0; /* Warna abu-abu soft untuk step belum aktif */
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-weight: bold;
        }
        .step-item.active { color: #2d7a32; }
        .step-item.active .step-number { background: #2d7a32; }
        .step-item.completed .step-number { background: #81c784; } /* Warna hijau muda jika sudah lewat */

        /* Form Card Style */
        .form-card { border: none; border-radius: 15px; background: white; }
        .section-title { color: #2d7a32; font-weight: bold; margin-bottom: 30px; }
        .form-label { font-weight: 600; color: #444; font-size: 0.9rem; }
        .form-control, .form-select { 
            border-radius: 10px; 
            padding: 12px 15px; 
            border: 1px solid #e2e8f0;
            background-color: #fff;
        }
        .form-control:focus { border-color: #2d7a32; box-shadow: 0 0 0 0.25rem rgba(45, 122, 50, 0.1); }
        
        .btn-next {
            background-color: #2d7a32;
            border: none;
            padding: 10px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-next:hover { background-color: #246328; transform: translateX(5px); }
    </style>
</head>
<body>

<?php include('../wali_sidebar.php'); ?>

<div class="main-content">
    <header class="mb-5">
        <h3 class="fw-bold text-success">Form Pendaftaran Siswa</h3>
    </header>

    <div class="step-container">
        <div class="step-item active">
            <span class="step-number">1</span> Data Anak
        </div>
        <i class="fas fa-chevron-right text-muted mx-2"></i>
        <div class="step-item">
            <span class="step-number">2</span> Data Orang Tua
        </div>
        <i class="fas fa-chevron-right text-muted mx-2"></i>
        <div class="step-item">
            <span class="step-number">3</span> Konfirmasi
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card form-card shadow-sm p-4 p-md-5">
                <h5 class="section-title">Data Calon Siswa</h5>
                
                <form action="proses_step1.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label">Nama Lengkap Anak *</label>
                        <input type="text" class="form-control" name="nama_anak" placeholder="Masukkan nama lengkap anak" required>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Tempat Lahir *</label>
                            <input type="text" class="form-control" name="tempat_lahir" placeholder="Kota/Kabupaten" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir *</label>
                            <input type="text" class="form-control" name="tanggal_lahir" placeholder="hh/bb/tttt" required onfocus="(this.type='date')" onblur="(this.type='text')">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Jenis Kelamin *</label>
                        <select class="form-select" name="jenis_kelamin" required>
                            <option value="" selected disabled>Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Lengkap *</label>
                        <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="form-label">Program yang Dipilih *</label>
                        <select class="form-select" name="program" required>
                            <option value="" selected disabled>Pilih program</option>
                            <option value="KB">Kelompok Bermain (2-3 Tahun)</option>
                            <option value="A">TK A (4-5 Tahun)</option>
                            <option value="B">TK B (5-6 Tahun)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success btn-next text-white">
                            Selanjutnya <i class="fas fa-chevron-right ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="../../js/bootstrap.bundle.min.js"></script>
</body>
</html>
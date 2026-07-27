<?php
session_start();

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../login.php");
    exit;
}

// Cek apakah user sudah mengisi Step 1. Jika belum, paksa balik ke Step 1.
if (!isset($_SESSION['pendaftaran']['step1'])) {
    header("Location: form_pendaftaran_step1.php");
    exit;
}

// Ambil data dari session jika sudah pernah diisi (untuk fitur 'Kembali' dari Step 3)
$data_ortu = $_SESSION['pendaftaran']['step2'] ?? [];
$nama = $_SESSION['nama'] ?? 'Orang Tua';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Step 2 - PAUDQU Baiturrohman</title>

    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">

    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; z-index: 1000; }
        .main-content { margin-left: 250px; padding: 30px; }
        
        /* Stepper Style */
        .step-container { display: flex; align-items: center; justify-content: center; gap: 20px; margin-bottom: 40px; }
        .step-item { display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #888; font-weight: 500; }
        .step-number { 
            width: 32px; height: 32px; border-radius: 50%; 
            background: #cbd5e0; color: white; 
            display: flex; align-items: center; justify-content: center; font-weight: bold;
        }
        .step-item.active { color: #2d7a32; }
        .step-item.active .step-number { background: #2d7a32; }
        .step-item.completed .step-number { background: #81c784; }

        .form-card { border: none; border-radius: 15px; background: white; }
        .section-title { color: #2d7a32; font-weight: bold; margin-bottom: 30px; }
        .form-label { font-weight: 600; color: #444; font-size: 0.9rem; }
        .form-control { 
            border-radius: 10px; padding: 12px 15px; 
            border: 1px solid #e2e8f0; 
        }
        .form-control:focus { border-color: #2d7a32; box-shadow: 0 0 0 0.25rem rgba(45, 122, 50, 0.1); }
        
        .btn-custom { padding: 10px 30px; border-radius: 10px; font-weight: 600; transition: 0.3s; }
        .btn-next { background-color: #2d7a32; border: none; color: white; }
        .btn-back { background-color: #f8f9fa; color: #666; border: 1px solid #ddd; text-decoration: none; }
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
        <div class="step-item completed">
            <span class="step-number"><i class="fas fa-check"></i></span> Data Anak
        </div>
        <i class="fas fa-chevron-right text-muted mx-2"></i>
        <div class="step-item active">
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
                <h5 class="section-title">Data Orang Tua</h5>
                
                <form action="proses_step2.php" method="POST">
                    
                    <div class="mb-5">
                        <h6 class="fw-bold text-success mb-3"><i class="fas fa-user-tie me-2"></i>Data Ayah</h6>
                        <div class="mb-3">
                            <label class="form-label">Nama Ayah *</label>
                            <input type="text" class="form-control" name="nama_ayah" 
                                   value="<?= $data_ortu['nama_ayah'] ?? '' ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Telepon Ayah *</label>
                                <input type="tel" class="form-control" name="telp_ayah" 
                                       value="<?= $data_ortu['telp_ayah'] ?? '' ?>" required 
                    pattern="[0-9]+" title="Hanya boleh memasukkan angka.">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <input type="text" class="form-control" name="pekerjaan_ayah" 
                                       value="<?= $data_ortu['pekerjaan_ayah'] ?? '' ?>">
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="mb-5">
                        <h6 class="fw-bold text-success mb-3"><i class="fas fa-user-graduate me-2"></i>Data Ibu</h6>
                        <div class="mb-3">
                            <label class="form-label">Nama Ibu *</label>
                            <input type="text" class="form-control" name="nama_ibu" 
                                   value="<?= $data_ortu['nama_ibu'] ?? '' ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Telepon Ibu *</label>
                                <input type="tel" class="form-control" name="telp_ibu" 
                                       value="<?= $data_ortu['telp_ibu'] ?? '' ?>" required 
                    pattern="[0-9]+" title="Hanya boleh memasukkan angka.">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <input type="text" class="form-control" name="pekerjaan_ibu" 
                                       value="<?= $data_ortu['pekerjaan_ibu'] ?? '' ?>">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="form_pendaftaran_step1.php" class="btn btn-custom btn-back">
                            <i class="fas fa-chevron-left me-2"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-custom btn-next">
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
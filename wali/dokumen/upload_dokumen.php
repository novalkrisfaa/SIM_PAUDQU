<?php
session_start();
require_once('../../config/database.php');

// 1. Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id'];

// 2. Ambil data pendaftaran (Cari ID Pendaftaran dulu)
$query = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user'");
$data = mysqli_fetch_assoc($query);

// 3. Validasi: Jika data pendaftaran belum ada sama sekali
if (!$data) {
    echo "<script>alert('Silahkan isi formulir pendaftaran terlebih dahulu!'); window.location='../form/data_anak';</script>";
    exit;
}

// 4. Definisikan variabel setelah dipastikan datanya ada
$id_pendaftaran = $data['id_pendaftaran'];

// 5. CEK: Apakah user sudah pernah upload dokumen (Cek akta sebagai indikator)
// Sekarang $id_pendaftaran sudah ada isinya, jadi query ini aman
$cek_dokumen = mysqli_query($conn, "SELECT id_dokumen FROM dokumen_pendaftaran WHERE id_pendaftaran = '$id_pendaftaran' AND jenis_dokumen = 'akta'");

if (mysqli_num_rows($cek_dokumen) > 0) {
    // Jika sudah pernah upload, lempar ke halaman sukses agar tidak double upload
    header("Location: upload_sukses.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Dokumen - PAUDQU Baiturrohman</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">

    <style>
        body { background-color: #f8f9fa; }
        .main-content { margin-left: 250px; padding: 30px; }
        .upload-card { border: 2px dashed #81c784; border-radius: 15px; background: #fff; transition: 0.3s; cursor: pointer; position: relative; }
        .upload-card:hover { border-color: #2d7a32; background-color: #f1f8f1; }
        .upload-card input[type="file"] { position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer; }
        .upload-icon { font-size: 2rem; color: #81c784; margin-bottom: 10px; }
        .file-label { font-weight: 600; color: #444; }
        .file-info { font-size: 0.8rem; color: #888; }
        .preview-name { font-size: 0.85rem; color: #2d7a32; font-weight: bold; margin-top: 5px; }
    </style>
</head>
<body>

<?php include('../wali_sidebar.php'); ?>

<div class="main-content">
    <header class="mb-4">
        <h3 class="fw-bold text-success">Upload Dokumen</h3>
        <p class="text-muted">Upload dokumen persyaratan pendaftaran (Format: PDF, JPG, PNG. Maksimal 2MB per file)</p>
    </header>

    <form action="proses_upload.php" method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-12 mb-4">
                <label class="file-label mb-2">Akta Kelahiran <span class="text-danger">*</span></label>
                <div class="upload-card p-4 text-center">
                    <input type="file" name="akta_kelahiran" required accept=".pdf,.jpg,.jpeg,.png" onchange="showFileName(this)">
                    <i class="fas fa-upload upload-icon"></i>
                    <p class="mb-1 fw-bold">Klik untuk upload Akta Kelahiran</p>
                    <p class="file-info mb-0">PDF, JPG, atau PNG (Maks. 2MB)</p>
                    <div class="preview-name"></div>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <label class="file-label mb-2">Kartu Keluarga <span class="text-danger">*</span></label>
                <div class="upload-card p-4 text-center">
                    <input type="file" name="kartu_keluarga" required accept=".pdf,.jpg,.jpeg,.png" onchange="showFileName(this)">
                    <i class="fas fa-upload upload-icon"></i>
                    <p class="mb-1 fw-bold">Klik untuk upload Kartu Keluarga</p>
                    <p class="file-info mb-0">PDF, JPG, atau PNG (Maks. 2MB)</p>
                    <div class="preview-name"></div>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <label class="file-label mb-2">KTP Orang Tua <span class="text-danger">*</span></label>
                <div class="upload-card p-4 text-center">
                    <input type="file" name="ktp_ortu" required accept=".pdf,.jpg,.jpeg,.png" onchange="showFileName(this)">
                    <i class="fas fa-upload upload-icon"></i>
                    <p class="mb-1 fw-bold">Klik untuk upload KTP Orang Tua</p>
                    <p class="file-info mb-0">PDF, JPG, atau PNG (Maks. 2MB)</p>
                    <div class="preview-name"></div>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <label class="file-label mb-2">Pas Foto Anak 3x4 <span class="text-danger">*</span></label>
                <div class="upload-card p-4 text-center">
                    <input type="file" name="foto_anak" required accept=".pdf,.jpg,.jpeg,.png" onchange="showFileName(this)">
                    <i class="fas fa-upload upload-icon"></i>
                    <p class="mb-1 fw-bold">Klik untuk upload Pas Foto Anak 3x4</p>
                    <p class="file-info mb-0">JPG atau PNG (Maks. 2MB)</p>
                    <div class="preview-name"></div>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <label class="file-label mb-2">Kartu Imunisasi (Opsional)</label>
                <div class="upload-card p-4 text-center">
                    <input type="file" name="imunisasi" required accept=".pdf,.jpg,.jpeg,.png" onchange="showFileName(this)">
                    <i class="fas fa-upload upload-icon"></i>
                    <p class="mb-1 fw-bold">Klik untuk upload Kartu Imunisasi</p>
                    <p class="file-info mb-0">PDF, JPG, atau PNG (Maks. 2MB)</p>
                    <div class="preview-name"></div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4 mb-5">
            <a href="form_pendaftaran_step3.php" class="btn btn-light px-4 fw-bold border">Kembali</a>
            <button type="submit" name="submit_upload" class="btn btn-success px-5 fw-bold shadow-sm">
                Lanjut ke Pembayaran <i class="fas fa-chevron-right ms-2"></i>
            </button>
        </div>
    </form>
</div>

<script>
    function showFileName(input) {
        const fileName = input.files[0].name;
        const preview = input.parentElement.querySelector('.preview-name');
        preview.innerText = "Terpilih: " + fileName;
    }
</script>

<script src="../../js/bootstrap.bundle.min.js"></script>
</body>
</html>
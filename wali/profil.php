<?php
session_start();
require_once('../config/database.php');

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
    header("Location: ../../login.php");
    exit;
}

$id_user = $_SESSION['id'];

// Ambil Data User
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-bottom: 25px; background: #fff; }
        .form-label { font-weight: 600; color: #444; font-size: 0.9rem; margin-bottom: 8px; }
        .form-control { border-radius: 8px; border: 1px solid #ced4da; padding: 10px 15px; }
        .form-control:focus { border-color: #2e7d32; box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.1); }
        .input-group-text { background: none; border: none; padding-left: 0; color: #666; }
        .btn-save { background-color: #2e7d32; color: white; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 600; transition: 0.3s; }
        .btn-save:hover { background-color: #1b5e20; color: white; transform: translateY(-2px); }
        
        @media (max-width: 992px) { .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>

<?php include('wali_sidebar.php'); ?>

<div class="main-content">
    <h3 class="fw-bold mb-4" style="color: #4b8a5f;">Profil Saya</h3>

    <div class="row">
        <div class="col-lg-12">
            
            <div class="card card-custom p-4">
                <h6 class="fw-bold mb-4 text-success">Informasi Profil</h6>
                <form action="proses_profil.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label"><i class="far fa-user me-2"></i> Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $user['nama'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="far fa-envelope me-2"></i> Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-phone me-2"></i> Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="<?= $user['telepon'] ?>" required>
                    </div>
                    <button type="submit" name="update_profil" class="btn btn-save">Simpan Perubahan</button>
                </form>
            </div>

            <div class="card card-custom p-4">
                <h6 class="fw-bold mb-4 text-success">Ubah Password</h6>
                <form action="proses_profil.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="pass_lama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="pass_baru" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi_pass" class="form-control" placeholder="Ulangi password baru" required>
                    </div>
                    <button type="submit" name="update_password" class="btn btn-save">Ubah Password</button>
                </form>
            </div>

            <div class="card card-custom p-4">
                <h6 class="fw-bold mb-3 text-success">Informasi Akun</h6>
                <div class="small text-muted mb-1">
                    Akun dibuat pada: <span class="text-dark"><?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
                </div>
                <div class="small text-muted">
                    Tipe Akun: <span class="text-dark">Orang Tua</span>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['msg'])): ?>
<script>
    const msg = "<?= $_SESSION['msg'] ?>";
    
    if (msg === 'profil_sukses') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Profil Anda telah diperbarui.',
            confirmButtonColor: '#2e7d32'
        });
    } else if (msg === 'pass_sukses') {
        Swal.fire({
            icon: 'success',
            title: 'Password Diganti!',
            text: 'Gunakan password baru untuk login berikutnya.',
            confirmButtonColor: '#2e7d32'
        });
    } else if (msg === 'pass_salah') {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Password lama yang Anda masukkan salah.',
            confirmButtonColor: '#d33'
        });
    } else if (msg === 'pass_mismatch') {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Cocok!',
            text: 'Konfirmasi password baru tidak sesuai.',
            confirmButtonColor: '#f9a825'
        });
    } else if (msg === 'error') {
        Swal.fire({
            icon: 'error',
            title: 'Sistem Error!',
            text: 'Terjadi kesalahan pada database.',
            confirmButtonColor: '#d33'
        });
    }
</script>
<?php unset($_SESSION['msg']); // Hapus pesan agar tidak muncul lagi saat refresh ?>
<?php endif; ?>
</body>
</html>
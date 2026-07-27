<?php
session_start();
include 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama       = trim($_POST['nama']);
    $email      = trim($_POST['email']);
    $telepon    = trim($_POST['telepon']);
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // 1. Validasi password
    if ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak cocok!";
    } 
    // 2. Validasi email sudah terdaftar atau belum
    else {

        $cek = mysqli_query($conn, "SELECT id_user FROM users WHERE email='$email'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Email sudah terdaftar. Silakan login.";
        } 
        else {
            // 3. Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // 4. Insert ke database
            $query = mysqli_query($conn, "
                INSERT INTO users (nama, email, telepon, password, role)
                VALUES ('$nama', '$email', '$telepon', '$password_hash', 'wali')
            ");

            if ($query) {
                $success = "Akun berhasil dibuat! Silakan login.";
            } else {
                $error = "Terjadi kesalahan. Coba lagi.";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Daftar Akun Baru - PPDB PAUDQU</title>
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
        <div class="card border-0 shadow-sm p-4" style="width: 100%; max-width: 450px; border-radius: 15px;">
            
            <div class="text-center mb-4">
                <img src="assets/logoPaudqu.png" alt="Logo PAUDQU" class="mb-3" style="width: 70px;">
                <h3 class="fw-bold text-success">Daftar Akun Baru</h3>
                <p class="text-muted small">Buat akun orang tua untuk mendaftar</p>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger py-2 small text-center"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if(isset($success)): ?>
                <div class="alert alert-success py-2 small text-center"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3 text-start">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control border-success-subtle" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label fw-semibold small">Email</label>
                    <input type="email" name="email" class="form-control border-success-subtle" placeholder="Masukkan email" required>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label fw-semibold small">Nomor Telepon</label>
                    <input type="tel" name="telepon" class="form-control border-success-subtle" placeholder="Contoh: 08123456789" required 
                    pattern="[0-9]+" title="Hanya boleh memasukkan angka.">
                </div>
                
                <div class="mb-3 text-start">
                    <label class="form-label fw-semibold small">Password</label>
                    <input type="password" name="password" class="form-control border-success-subtle" placeholder="Minimal 6 karakter" required minlength="6">
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" class="form-control border-success-subtle" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 fw-bold mb-3" style="background-color: #2d7a32; border: none; border-radius: 8px;">
                    Daftar Sekarang
                </button>

                <div class="text-center">
                    <span class="small text-muted">Sudah punya akun? 
                        <a href="auth/login.php" class="text-success text-decoration-none fw-bold">Login di sini</a>
                    </span>
                </div>
            </form>

            <div class="text-center mt-4 border-top pt-3">
                <a href="index.php" class="text-success text-decoration-none small">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
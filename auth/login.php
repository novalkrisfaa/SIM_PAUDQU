<?php
ini_set('session.cookie_path', '/');
error_reporting(E_ALL);

session_start(); // Cukup panggil satu kali di paling atas
include '../config/database.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil input dan sanitasi
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Query user berdasarkan email
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");

    if ($query && mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            
            // Set session (Gunakan data dari fetch database)
            $_SESSION['login'] = true;
            $_SESSION['id']    = $user['id'] ?? $user['id_user'] ?? $user['user_id'];
            $_SESSION['nama']  = $user['nama'];
            $_SESSION['role']  = $user['role'];

            // Regenerate session ID untuk keamanan (Best practice TI)
            session_regenerate_id(true);

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header("Location: ../admin/admin_dashboard.php");
            } elseif ($user['role'] === 'kepala') {
                header("Location: ../kepala/kepala_dashboard.php");
            } else {
                header("Location: ../wali/wali_dashboard.php");
            }
            exit;

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <title>Masuk Akun - PAUDQU Baiturrohman</title>
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card border-0 shadow-sm p-4" style="width: 100%; max-width: 450px; border-radius: 15px;">
            
            <div class="text-center mb-4">
                <img src="../assets/logoPaudqu.png" class="mb-3" style="width: 70px;" alt="Logo PAUD">
                <h3 class="fw-bold text-success">Selamat Datang</h3>
                <p class="text-muted small">Login ke sistem PPDB</p>
            </div>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Email / Username</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required 
                           style="border-color: #dee2e6; border-radius: 8px;">
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required 
                           style="border-color: #dee2e6; border-radius: 8px;">
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 fw-bold mb-3" 
                        style="background-color: #2d7a32; border: none; border-radius: 8px;">
                    Masuk
                </button>

                <div class="text-center mb-4">
                    <span class="small text-muted">Belum punya akun? 
                        <a href="../register.php" class="text-success text-decoration-none fw-bold">Daftar di sini</a>
                    </span>
                </div>

                <div class="p-3 rounded-3" style="background-color: #f8f9fa; border: 1px solid #eee;">
                    <p class="fw-bold mb-1 small" style="font-size: 0.85rem;">Akun Demo:</p>
                    <p class="text-muted mb-0" style="font-size: 0.75rem;">Wali : wali@gmail.com | pass: 112233</p>
                    <p class="text-muted mb-0" style="font-size: 0.75rem;">Admin : admin@gmail.com | pass: 223344</p>
                    <p class="text-muted mb-0" style="font-size: 0.75rem;">kepala : kepala@gmail.com | pass: 334455</p>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="../index.php" class="text-success text-decoration-none small">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
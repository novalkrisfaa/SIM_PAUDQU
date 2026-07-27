<?php
session_start();
require_once('../config/database.php');

if (isset($_POST['update_profil'])) {
    $id_user = $_SESSION['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

    $sql = "UPDATE users SET nama='$nama', email='$email', telepon='$telepon' WHERE id='$id_user'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['nama'] = $nama; // Update session nama agar di sidebar berubah
        $_SESSION['msg'] = 'profil_sukses';
    } else {
        $_SESSION['msg'] = 'error';
    }
    header("Location: profil.php");
    exit;
}

if (isset($_POST['update_password'])) {
    $id_user = $_SESSION['id'];
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    $konfirmasi = $_POST['konfirmasi_pass'];

    // Ambil password lama dari DB
    $query = mysqli_query($conn, "SELECT password FROM users WHERE id = '$id_user'");
    $data = mysqli_fetch_assoc($query);

    if (password_verify($pass_lama, $data['password'])) {
        if ($pass_baru === $konfirmasi) {
            $hash_baru = password_hash($pass_baru, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password='$hash_baru' WHERE id='$id_user'";
            
            if (mysqli_query($conn, $sql)) {
                $_SESSION['msg'] = 'pass_sukses';
            } else {
                $_SESSION['msg'] = 'error';
            }
        } else {
            $_SESSION['msg'] = 'pass_mismatch';
        }
    } else {
        $_SESSION['msg'] = 'pass_salah';
    }
    header("Location: profil.php");
    exit;
}
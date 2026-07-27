<?php
session_start();
include '../config/database.php';

// Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $aksi = mysqli_real_escape_string($conn, $_GET['aksi']);

    // Validasi input aksi sesuai ENUM
    if (in_array($aksi, ['Diterima', 'Ditolak', 'Pending'])) {
        $update = mysqli_query($conn, "UPDATE pendaftaran SET status_pendaftaran = '$aksi' WHERE id_pendaftaran = '$id'");

        if ($update) {
            header("Location: verifikasi_pendaftaran.php?status=success");
            exit;
        } else {
            echo "Gagal memperbarui data: " . mysqli_error($conn);
        }
    } else {
        echo "Aksi tidak valid.";
    }
} else {
    header("Location: verifikasi_pendaftaran.php");
    exit;
}
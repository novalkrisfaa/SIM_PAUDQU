<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    exit;
}

if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $aksi = mysqli_real_escape_string($conn, $_GET['aksi']);

    // Update status pembayaran
    $sql = "UPDATE pembayaran SET status_pembayaran = '$aksi' WHERE id_pembayaran = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: verifikasi_pembayaran.php?msg=updated");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
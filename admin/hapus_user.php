<?php
session_start();
include '../config/database.php';

if (isset($_GET['id'])) {
    $id_user = mysqli_real_escape_string($conn, $_GET['id']);

    // Ambil semua file dokumen untuk dihapus dari folder
    $q_files = mysqli_query($conn, "SELECT d.jenis_dokumen, d.nama_file FROM dokumen_pendaftaran d 
                                   JOIN pendaftaran p ON d.id_pendaftaran = p.id_pendaftaran 
                                   WHERE p.id_user = '$id_user'");
    while ($f = mysqli_fetch_assoc($q_files)) {
        @unlink("../uploads/dokumen/" . $f['jenis_dokumen'] . "/" . $f['nama_file']);
    }

    // Hapus User (Otomatis hapus pendaftaran, pembayaran, & record dokumen karena CASCADE)
    mysqli_query($conn, "DELETE FROM users WHERE id_user = '$id_user'");
    header("Location: akun_orangtua.php?msg=deleted");
}
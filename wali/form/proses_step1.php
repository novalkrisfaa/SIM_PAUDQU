<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dan sanitasi sederhana
    $_SESSION['pendaftaran']['step1'] = [
        'nama_anak'     => htmlspecialchars($_POST['nama_anak']),
        'tempat_lahir'  => htmlspecialchars($_POST['tempat_lahir']),
        'tanggal_lahir' => htmlspecialchars($_POST['tanggal_lahir']),
        'jenis_kelamin' => htmlspecialchars($_POST['jenis_kelamin']),
        'alamat'        => htmlspecialchars($_POST['alamat']),
        'program'       => htmlspecialchars($_POST['program']),
        'id_user'       => $_SESSION['id_user'] // Pastikan saat login kamu simpan ID User di session
    ];

    // Lanjut ke step 2
    header("Location: data_orangtua.php");
    exit;
}
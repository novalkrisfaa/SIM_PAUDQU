<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simpan data step 2 ke session
    $_SESSION['pendaftaran']['step2'] = [
        'nama_ayah'      => htmlspecialchars($_POST['nama_ayah']),
        'telp_ayah'      => htmlspecialchars($_POST['telp_ayah']),
        'pekerjaan_ayah' => htmlspecialchars($_POST['pekerjaan_ayah']),
        'nama_ibu'       => htmlspecialchars($_POST['nama_ibu']),
        'telp_ibu'       => htmlspecialchars($_POST['telp_ibu']),
        'pekerjaan_ibu'  => htmlspecialchars($_POST['pekerjaan_ibu']),
    ];

    // Lanjut ke Step 3 (Konfirmasi)
    header("Location: konfirmasi.php");
    exit;
}
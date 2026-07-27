<?php
session_start();
require_once('../../config/database.php');

if (isset($_POST['submit_bayar'])) {
    $id_user = $_SESSION['id'];
    
    // 1. Dapatkan ID Pendaftaran
    $q_pendaftaran = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user'");
    $d_pendaftaran = mysqli_fetch_assoc($q_pendaftaran);
    $id_pendaftaran = $d_pendaftaran['id_pendaftaran'];

    // 2. Konfigurasi Upload
    $target_dir = "../../pembayaran/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file = $_FILES['bukti_transfer'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];

    if (in_array($file_ext, $allowed_ext)) {
        // Nama file unik: BAYAR_ID_TIME.EXT
        $new_filename = "BAYAR_" . $id_pendaftaran . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            // 3. Simpan ke Tabel Pembayaran (Opsi 2 - Tabel Terpisah)
            $sql = "INSERT INTO pembayaran (id_pendaftaran, bukti_transfer, status_pembayaran) 
                    VALUES ('$id_pendaftaran', '$new_filename', 'Menunggu Verifikasi')";
            
            if (mysqli_query($conn, $sql)) {
                echo "<script>
                        alert('Bukti pembayaran berhasil diupload! Pendaftaran Anda akan segera diproses.');
                        window.location='../status_pendaftaran.php';
                      </script>";
            } else {
                echo "Database Error: " . mysqli_error($conn);
            }
        } else {
            echo "Gagal mengunggah file ke server.";
        }
    } else {
        echo "<script>alert('Format file tidak didukung!'); window.history.back();</script>";
    }
}

// ... bagian akhir query insert pembayaran ...
if (mysqli_query($conn, $sql)) {
    // Redirect ke halaman sukses yang baru kita buat
    header("Location: pembayaran_sukses.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
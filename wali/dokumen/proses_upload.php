<?php
session_start();
require_once('../../config/database.php');

if (isset($_POST['submit_upload'])) {
    $id_user = $_SESSION['id'];
    
    // 1. Cari ID Pendaftaran milik user ini
    $q_pendaftaran = mysqli_query($conn, "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user'");
    $d_pendaftaran = mysqli_fetch_assoc($q_pendaftaran);
    $id_pendaftaran = $d_pendaftaran['id_pendaftaran'];

    // Map antara name di HTML dengan ENUM di database (sekaligus nama folder)
    $file_map = [
        'akta_kelahiran' => 'akta',
        'kartu_keluarga' => 'kk',
        'ktp_ortu'       => 'ktp',
        'foto_anak'      => 'foto',
        'imunisasi'      => 'imunisasi'
    ];

    foreach ($file_map as $html_name => $db_enum) {
        if (!empty($_FILES[$html_name]['name'])) {
            
            // 2. Tentukan Folder Tujuan Spesifik (Misal: ../../uploads/dokumen/kk/)
            $target_dir = "../../uploads/dokumen/" . $db_enum . "/";
            
            // Buat folder secara otomatis jika belum ada
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $file_name = $_FILES[$html_name]['name'];
            $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Nama file unik agar tidak bentrok
            $new_name = $id_pendaftaran . "_" . $db_enum . "_" . time() . "." . $file_ext;
            $target_file = $target_dir . $new_name;

            // 3. Pindahkan file ke sub-folder masing-masing
            if (move_uploaded_file($_FILES[$html_name]['tmp_name'], $target_file)) {
                
                // Cek data lama untuk fitur update/revisi
                $cek_dokumen = mysqli_query($conn, "SELECT id_dokumen FROM dokumen_pendaftaran 
                                                   WHERE id_pendaftaran = '$id_pendaftaran' 
                                                   AND jenis_dokumen = '$db_enum'");
                
                if (mysqli_num_rows($cek_dokumen) > 0) {
                    $sql = "UPDATE dokumen_pendaftaran SET nama_file = '$new_name' 
                            WHERE id_pendaftaran = '$id_pendaftaran' AND jenis_dokumen = '$db_enum'";
                } else {
                    $sql = "INSERT INTO dokumen_pendaftaran (id_pendaftaran, jenis_dokumen, nama_file) 
                            VALUES ('$id_pendaftaran', '$db_enum', '$new_name')";
                }
                
                mysqli_query($conn, $sql);
            }
        }
    }

    // Berhasil semua, lanjut ke pembayaran
    header("Location: ../pembayaran/pembayaran.php");
    exit;
}

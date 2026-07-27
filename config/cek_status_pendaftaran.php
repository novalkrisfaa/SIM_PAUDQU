<?php
// Pastikan database sudah terhubung sebelum file ini dipanggil
// Kita asumsikan variabel session id user adalah $_SESSION['id']

if (isset($_SESSION['id'])) {
    $id_user = $_SESSION['id'];

    // Query untuk cek apakah id_user sudah ada di tabel pendaftaran
    $check_query = "SELECT id_pendaftaran FROM pendaftaran WHERE id_user = '$id_user' LIMIT 1";
    $result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($result) > 0) {
        // Jika data ditemukan, langsung lempar ke Step 3 (Halaman Sukses)
        // Kita gunakan path absolut atau relatif sesuai struktur foldermu
        header("Location: ../form/konfirmasi.php");
        exit();
    }
}
?>
<?php
session_start();
include '../config/database.php';
$id = mysqli_real_escape_string($conn, $_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id'"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $telepon = $_POST['telepon'];
    mysqli_query($conn, "UPDATE users SET nama='$nama', telepon='$telepon' WHERE id_user='$id'");
    header("Location: akun_orangtua.php?msg=updated");
}
?>
<div class="main-content">
    <h3>Edit Akun Orang Tua</h3>
    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control mb-3" value="<?= $data['nama'] ?>">
        <label>Telepon</label>
        <input type="text" name="telepon" class="form-control mb-3" value="<?= $data['telepon'] ?>">
        <button type="submit" name="update" class="btn btn-success">Simpan Perubahan</button>
    </form>
</div>
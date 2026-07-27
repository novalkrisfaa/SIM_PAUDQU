<?php
include '../config/database.php';
$result = mysqli_query($conn, "SELECT nama, email, telepon, created_at FROM users WHERE role = 'wali'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Orang Tua</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #2d7a32; color: white; }
    </style>
</head>
<body onload="window.print()">
    <h2 style="text-align:center">Laporan Data Akun Orang Tua</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Bergabung</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['telepon'] ?></td>
                <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
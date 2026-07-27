<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'kepala') {
    exit('Akses ditolak');
}

// Query hanya siswa yang Disetujui
$query = mysqli_query($conn, "SELECT p.*, u.nama as nama_anak, u.nama as nama_ortu
                              FROM pendaftaran p 
                              JOIN users u ON p.id_user = u.id_user
                              WHERE p.status_pendaftaran = 'Disetujui'
                              ORDER BY p.nama_anak ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Siswa Diterima - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: white !important; font-family: 'Times New Roman', serif; }
        .kop-surat { border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="container mt-4">
        <div class="kop-surat text-center">
            <h3>PAUDQU BAITURROHMAN</h3>
            <p>Laporan Resmi Penerimaan Siswa Baru - Tahun Ajaran 2026</p>
        </div>

        <h5 class="text-center mb-4 text-uppercase">DAFTAR SISWA YANG DITERIMA</h5>

        <table class="table table-bordered table-sm">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Orang Tua</th>
                    <th>Jenis Kelamin</th>
                    <th>Program</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $row['nama_anak'] ?></td>
                    <td><?= $row['nama_ortu'] ?></td>
                    <td class="text-center"><?= $row['jenis_kelamin'] ?></td>
                    <td class="text-center"><?= $row['program'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Dicetak pada: <?= date('d/m/Y') ?></p>
                <br><br><br>
                <p class="fw-bold">( Kepala PAUDQU Baiturrohman )</p>
            </div>
        </div>
    </div>
</body>
</html>
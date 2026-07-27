<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'kepala') {
    exit('Akses ditolak');
}

// QUERY REVISI: Sesuaikan nama kolom dengan struktur database kamu
$query = mysqli_query($conn, "SELECT b.*, p.nama_anak, p.nama_ayah 
                              FROM pembayaran b
                              JOIN pendaftaran p ON b.id_pendaftaran = p.id_pendaftaran
                              JOIN users u ON p.id_user = u.id_user
                              WHERE b.status_pembayaran = 'Lunas'
                              ORDER BY b.id_pembayaran DESC"); // Gunakan id_pembayaran jika tanggal_bayar error

if (!$query) {
    die("Query Error: " . mysqli_error($conn));
}

// Hitung Total Uang
$total_query = mysqli_query($conn, "SELECT SUM(nominal) as total FROM pembayaran WHERE status_pembayaran = 'Lunas'");
$total_duit = mysqli_fetch_assoc($total_query)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: white !important; font-family: 'Times New Roman', serif; }
        .kop-surat { border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .total-row { background-color: #eee !important; font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="container mt-4">
        <div class="kop-surat text-center">
            <h3>PAUDQU BAITURROHMAN</h3>
            <p>Laporan Pendapatan Biaya Administrasi PPDB</p>
        </div>

        <h5 class="text-center mb-4 text-uppercase">LAPORAN PEMBAYARAN TERVERIFIKASI</h5>

        <table class="table table-bordered table-sm">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>ID Bayar</th>
                    <th>Nama Anak</th>
                    <th>Wali Murid</th>
                    <th>Nominal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center">#<?= $row['id_pembayaran'] ?></td>
                    <td><?= $row['nama_anak'] ?></td>
                    <td><?= $row['nama_ayah'] ?></td>
                    <td class="text-end">Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
                <tr class="total-row">
                    <td colspan="4" class="text-center">TOTAL PENDAPATAN</td>
                    <td class="text-end">Rp <?= number_format($total_duit, 0, ',', '.') ?></td>
                </tr>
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
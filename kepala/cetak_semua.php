<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'kepala') {
    exit('Akses ditolak');
}

// Ambil Data
$query = mysqli_query($conn, "SELECT p.*, u.nama as nama_ortu 
                              FROM pendaftaran p 
                              JOIN users u ON p.id_user = u.id_user
                              ORDER BY p.tanggal_daftar DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pendaftaran - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: white !important; font-family: 'Times New Roman', serif; }
        .kop-surat { border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
        @media print {
            .no-print { display: none; }
            @page { margin: 1cm; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container mt-4">
        <div class="kop-surat text-center">
            <h3 class="mb-0">PAUDQU BAITURROHMAN</h3>
            <p class="mb-0">Alamat: Jl. Contoh No. 123, Kota, Provinsi</p>
            <p class="small">Laporan Pendaftaran Siswa Baru - Tahun Ajaran 2026</p>
        </div>

        <h5 class="text-center mb-4 text-uppercase">Laporan Seluruh Pendaftaran</h5>

        <table class="table table-bordered table-sm">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Nama Orang Tua</th>
                    <th>Program</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query)) : 
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $row['nama_anak'] ?></td>
                    <td><?= $row['nama_ortu'] ?></td>
                    <td><?= $row['program'] ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal_daftar'])) ?></td>
                    <td class="text-center"><?= $row['status_pendaftaran'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Dicetak pada: <?= date('d/m/Y') ?></p>
                <p>Mengetahui,</p>
                <br><br><br>
                <p class="fw-bold">( Kepala PAUDQU Baiturrohman )</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">Klik Cetak</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup Halaman</button>
    </div>

</body>
</html>
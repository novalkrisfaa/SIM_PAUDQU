<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') { exit; }

$type = $_GET['type'] ?? 'all';
$judul = "Laporan Pendaftaran";
$query = "";

if ($type == 'bayar') {
    $judul = "Laporan Pembayaran Administrasi";
    $query = "SELECT p.*, d.nama_anak, u.nama as nama_ortu FROM pembayaran p 
              JOIN pendaftaran d ON p.id_pendaftaran = d.id_pendaftaran 
              JOIN users u ON d.id_user = u.id_user WHERE p.status_pembayaran = 'Lunas'";
} elseif ($type == 'diterima') {
    $judul = "Laporan Siswa Diterima";
    $query = "SELECT * FROM pendaftaran WHERE status_pendaftaran = 'Disetujui'";
} else {
    $query = "SELECT * FROM pendaftaran";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title><?= $judul ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; mb: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">Klik untuk Cetak / Save PDF</button>
    </div>

    <div class="header">
        <h2>PAUDQU BAITURROHMAN</h2>
        <p>Laporan Data Administrasi - Tanggal: <?= date('d/m/Y') ?></p>
        <h3 style="text-transform: uppercase;"><?= $judul ?></h3>
    </div>

    <table>
        <thead>
            <?php if($type == 'bayar'): ?>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Orang Tua</th>
                    <th>Tanggal Bayar</th>
                    <th>Nominal</th>
                </tr>
            <?php else: ?>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Program</th>
                    <th>Status</th>
                    <th>Tgl Daftar</th>
                </tr>
            <?php endif; ?>
        </thead>
        <tbody>
            <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <?php if($type == 'bayar'): ?>
                        <td><?= $row['nama_anak'] ?></td>
                        <td><?= $row['nama_ortu'] ?></td>
                        <td><?= $row['tanggal_bayar'] ?></td>
                        <td>Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                    <?php else: ?>
                        <td><?= $row['nama_anak'] ?></td>
                        <td><?= $row['program'] ?></td>
                        <td><?= $row['status_pendaftaran'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['created_at'] ?? 'now')) ?></td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
        <br><br>
        <p>(..................................)</p>
        <p>Admin PAUDQU</p>
    </div>

    <script>
        // Otomatis buka dialog print saat halaman dimuat
        window.onload = function() { window.print(); }
    </script>
</body>
</html>
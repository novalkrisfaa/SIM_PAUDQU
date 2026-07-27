<?php
session_start();

// Gunakan path absolut dari root dokumen atau pastikan path relatifnya benar
// Saya sarankan gunakan require_once agar error terlihat jika file tidak ada
require_once '../config/database.php'; 

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Cek apakah variabel $conn benar-benar ada
if (!isset($conn)) {
    die("Error: Variabel koneksi (\$conn) tidak ditemukan. Pastikan file database.php sudah benar.");
}

// Logika Pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

/**
 * SOLUSI PERMANEN:
 * Kita ambil ID Pembayaran TERBARU untuk setiap pendaftaran (Subquery),
 * lalu kita tarik data lengkap berdasarkan ID tersebut.
 */
$query = "SELECT 
            p.id_pembayaran, 
            p.nominal, 
            p.status_pembayaran, 
            p.tanggal_bayar, 
            p.bukti_transfer,
            d.id_pendaftaran,
            d.nama_anak, 
            d.program, 
            u.nama AS nama_ortu, 
            u.email, 
            u.telepon 
          FROM pembayaran p
          INNER JOIN pendaftaran d ON p.id_pendaftaran = d.id_pendaftaran
          INNER JOIN users u ON d.id_user = u.id_user
          WHERE p.id_pembayaran IN (
              SELECT MAX(id_pembayaran) 
              FROM pembayaran 
              GROUP BY id_pendaftaran
          )";

// Tambahkan filter pencarian jika ada
if (!empty($search)) {
    $query .= " AND (d.nama_anak LIKE '%$search%' OR u.nama LIKE '%$search%')";
}

// Urutkan berdasarkan tanggal bayar terbaru
$query .= " ORDER BY p.tanggal_bayar DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }
        .nav-link { color: #666; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #2d7a32; color: white !important; }
        .table thead { background-color: #2d7a32; color: white; }
        
        /* Badge Styles sesuai request: Background Pudar, Teks Tegas */
        .badge-lunas { background-color: #d4edda !important; color: #155724 !important; border: 1px solid #c3e6cb; }
        .badge-menunggu { background-color: #fff3cd !important; color: #856404 !important; border: 1px solid #ffeeba; }
        .badge-gagal { background-color: #f8d7da !important; color: #721c24 !important; border: 1px solid #f5c6cb; }
        
        .badge-status { padding: 6px 16px; border-radius: 50px; font-weight: 600; font-size: 0.85rem; }
        .img-bukti { width: 100%; border-radius: 8px; cursor: pointer; border: 1px solid #ddd; }
        .detail-card { background: #f9f9f9; border-radius: 10px; padding: 15px; margin-bottom: 15px; }
    </style>
</head>
<body>

<?php include('../admin/sidebar.php'); ?>

<div class="main-content">
    <header class="mb-4">
        <h3 class="fw-bold text-success">Verifikasi Pembayaran</h3>
        <p class="text-muted">Konfirmasi bukti transfer biaya administrasi pendaftaran.</p>
    </header>

    <div class="card border-0 shadow-sm p-3 mb-4">
        <form action="" method="GET" class="row g-2">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" 
                           placeholder="Cari nama siswa atau orang tua..." value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-success" type="submit">Cari</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60" class="text-center">No</th>
                        <th>Nama Siswa</th>
                        <th>Orang Tua</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): 
                            $status_class = ($row['status_pembayaran'] == 'Lunas') ? 'lunas' : (($row['status_pembayaran'] == 'Gagal') ? 'gagal' : 'menunggu');
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_anak']); ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_ortu']); ?></td>
                            <td>Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge-status badge-<?= $status_class ?>">
                                    <?= ($row['status_pembayaran'] == 'Menunggu Verifikasi') ? 'Menunggu' : $row['status_pembayaran']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group gap-2">
                                    <button class="btn btn-sm btn-light border text-primary btn-detail" 
                                            data-bs-toggle="modal" data-bs-target="#modalDetail"
                                            data-json='<?= json_encode($row); ?>'>
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <?php if($row['status_pembayaran'] !== 'Lunas'): ?>
                                    <a href="proses_pembayaran.php?id=<?= $row['id_pembayaran']; ?>&aksi=Lunas" 
                                       class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pembayaran Lunas?')">
                                        <i class="fas fa-check-circle"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data pembayaran.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-success">Detail Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="detail-card">
                    <p class="mb-1 small text-muted text-uppercase fw-bold">Informasi Siswa</p>
                    <div class="d-flex justify-content-between"><span>Nama Siswa:</span><strong id="det-siswa"></strong></div>
                    <div class="d-flex justify-content-between"><span>Program:</span><span id="det-program"></span></div>
                    <div class="d-flex justify-content-between"><span>Orang Tua:</span><span id="det-ortu"></span></div>
                </div>

                <div class="detail-card">
                    <p class="mb-1 small text-muted text-uppercase fw-bold">Rincian Bayar</p>
                    <div class="d-flex justify-content-between"><span>Nominal:</span><strong class="text-success" id="det-nominal"></strong></div>
                    <div class="d-flex justify-content-between"><span>Tanggal:</span><span id="det-tgl"></span></div>
                    <div class="d-flex justify-content-between mt-2">
                        <span>Status:</span>
                        <span id="det-status" class="badge-status"></span>
                    </div>
                </div>

                <p class="small text-muted mb-2 fw-bold">BUKTI TRANSFER</p>
                <a id="det-link-img" target="_blank">
                    <img id="det-img" src="" class="img-bukti" alt="Bukti Transfer">
                </a>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.btn-detail').forEach(btn => {
        btn.addEventListener('click', function() {
            const data = JSON.parse(this.getAttribute('data-json'));
            
            document.getElementById('det-siswa').innerText = data.nama_anak;
            document.getElementById('det-program').innerText = data.program;
            document.getElementById('det-ortu').innerText = data.nama_ortu;
            document.getElementById('det-nominal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.nominal);
            document.getElementById('det-tgl').innerText = data.tanggal_bayar;
            
            // Gambar Bukti (Sesuaikan path folder upload kamu)
            const imgPath = "../../uploads/pembayaran/" + data.bukti_transfer;
            document.getElementById('det-img').src = imgPath;
            document.getElementById('det-link-img').href = imgPath;

            // Status Badge Modal
            const st = data.status_pembayaran;
            const badge = document.getElementById('det-status');
            badge.innerText = st;
            badge.className = 'badge-status ' + (st === 'Lunas' ? 'badge-lunas' : (st === 'Gagal' ? 'badge-gagal' : 'badge-menunggu'));
        });
    });
</script>
</body>
</html>
<?php
session_start();
include '../config/database.php'; 

// Proteksi Halaman
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* LOGIKA PENCARIAN */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

// Query Mengambil Data Lengkap (Termasuk id_pendaftaran untuk identitas aksi)
$query = "SELECT * FROM pendaftaran WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (nama_anak LIKE '%$search%' OR nama_ayah LIKE '%$search%' OR program LIKE '%$search%')";
}

$query .= " ORDER BY nama_anak ASC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

$data_siswa = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_siswa[] = $row;
}
    
$total_data = count($data_siswa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Orang Tua - PAUDQU Baiturrohman</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        body body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }
        .nav-link { color: #666; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #2d7a32; color: white !important; }
        .table thead { background-color: #2d7a32; color: white; }

        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden; }
        .badge-status { border-radius: 50px; padding: 6px 15px; font-weight: 500; font-size: 0.8rem; }
        .btn-action { border-radius: 8px; transition: 0.2s; border: 1px solid #eee; }
        .btn-action:hover { background: #f0f0f0; transform: translateY(-2px); }
        
        /* Modal Style agar mirip gambar user */
        .modal-content { border-radius: 15px; border: none; }
        .detail-section { background: #f9f9f9; border-radius: 10px; padding: 15px; margin-bottom: 20px; }
        .detail-label { color: #2d7a32; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 10px; display: block; }
        .info-row { margin-bottom: 8px; display: flex; }
        .info-label { width: 160px; font-weight: 600; color: #444; }
        .info-value { color: #666; flex: 1; }
    </style>
</head>
<body>

    <?php include('../admin/sidebar.php'); ?>

    <div class="main-content">
        <header class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold text-success">Data Siswa</h3>
                <p class="text-muted small">Kelola pendaftaran santri baru PAUDQU Baiturrohman</p>
            </div>
            <div class="text-end">
                <span class="badge bg-success px-3 py-2">Total: <?= $total_data ?> Santri</span>
            </div>
        </header>

        <div class="card border-0 shadow-sm p-3 mb-4">
            <form action="" method="GET" class="row g-2">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Cari nama siswa atau wali..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-success" type="submit">Cari</button>
                    </div>
                </div>
                <?php if(!empty($search)): ?>
                <div class="col-md-2">
                    <a href="data_siswa.php" class="btn btn-light text-danger w-100">Reset</a>
                </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th>Nama Siswa</th>
                            <th>L/P</th>
                            <th>Program</th>
                            <th>Nama Ayah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data_siswa)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Data tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($data_siswa as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['nama_anak']); ?></td>
                                <td><?= ($row['jenis_kelamin'] == 'Laki-laki') ? 'L' : 'P'; ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $row['program']; ?></span></td>
                                <td><?= htmlspecialchars($row['nama_ayah']); ?></td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-sm btn-light text-primary border btn-review" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDetail" 
                                            data-json='<?= json_encode($row); ?>'>
                                        <i class="fas fa-eye"></i> Review
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-success">Detail Pendaftaran Santri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <div class="detail-section">
                        <span class="detail-label">Identitas Siswa</span>
                        <div class="info-row"><div class="info-label">Nama Lengkap</div><div class="info-value" id="det-nama"></div></div>
                        <div class="info-row"><div class="info-label">Tempat, Tgl Lahir</div><div class="info-value" id="det-ttl"></div></div>
                        <div class="info-row"><div class="info-label">Jenis Kelamin</div><div class="info-value" id="det-jk"></div></div>
                        <div class="info-row"><div class="info-label">Alamat Lengkap</div><div class="info-value" id="det-alamat"></div></div>
                        <div class="info-row"><div class="info-label">Program</div><div class="info-value" id="det-program"></div></div>
                    </div>

                    <div class="detail-section">
                        <span class="detail-label">Data Orang Tua</span>
                        <div class="row">
                            <div class="col-md-6 border-end">
                                <p class="small fw-bold text-success mb-2">Ayah</p>
                                <div class="mb-1"><strong>Nama:</strong> <span id="det-ayah"></span></div>
                                <div class="mb-1"><strong>Telp:</strong> <span id="det-telp-ayah"></span></div>
                                <div class="mb-1"><strong>Kerja:</strong> <span id="det-kerja-ayah"></span></div>
                            </div>
                            <div class="col-md-6 ps-md-4">
                                <p class="small fw-bold text-success mb-2">Ibu</p>
                                <div class="mb-1"><strong>Nama:</strong> <span id="det-ibu"></span></div>
                                <div class="mb-1"><strong>Telp:</strong> <span id="det-telp-ibu"></span></div>
                                <div class="mb-1"><strong>Kerja:</strong> <span id="det-kerja-ibu"></span></div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-section mb-0">
                        <span class="detail-label">Status Saat Ini</span>
                        <div id="det-status-badge" class="badge badge-status"></div>
                    </div>

                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.btn-review').forEach(button => {
            button.addEventListener('click', function() {
                // Parse data JSON dari atribut tombol
                const data = JSON.parse(this.getAttribute('data-json'));

                // Masukkan data ke elemen modal
                document.getElementById('det-nama').innerText = data.nama_anak;
                document.getElementById('det-ttl').innerText = data.tempat_lahir + ', ' + data.tanggal_lahir;
                document.getElementById('det-jk').innerText = data.jenis_kelamin;
                document.getElementById('det-alamat').innerText = data.alamat;
                document.getElementById('det-program').innerText = data.program;

                document.getElementById('det-ayah').innerText = data.nama_ayah;
                document.getElementById('det-telp-ayah').innerText = data.telp_ayah;
                document.getElementById('det-kerja-ayah').innerText = data.pekerjaan_ayah;
                
                document.getElementById('det-ibu').innerText = data.nama_ibu;
                document.getElementById('det-telp-ibu').innerText = data.telp_ibu;
                document.getElementById('det-kerja-ibu').innerText = data.pekerjaan_ibu;

                // Update Badge Status
                const badge = document.getElementById('det-status-badge');
                const status = data.status_pendaftaran || 'Pending';
                badge.innerText = status;
                
                // Ganti warna sesuai status
                badge.className = 'badge badge-status ' + 
                    (status === 'Diterima' ? 'bg-success' : 
                    (status === 'Ditolak' ? 'bg-danger' : 'bg-warning text-dark'));
            });
        });
    </script>
</body>
</html>
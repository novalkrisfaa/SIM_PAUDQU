<?php
session_start();
include '../config/database.php'; 

// 1. Proteksi Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// 2. Query Optimal
$query = "SELECT * FROM pendaftaran";
if (!empty($search)) {
    $query .= " WHERE nama_anak LIKE '%$search%' OR nama_ayah LIKE '%$search%'";
}
$query .= " ORDER BY tanggal_daftar DESC";

$result = mysqli_query($conn, $query);

$data_pendaftaran = [];
$ids = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_pendaftaran[] = $row;
    $ids[] = $row['id_pendaftaran'];
}

$all_docs = [];
if (!empty($ids)) {
    $ids_string = implode("','", $ids);
    $doc_query = mysqli_query($conn, "SELECT id_pendaftaran, jenis_dokumen, nama_file FROM dokumen_pendaftaran WHERE id_pendaftaran IN ('$ids_string')");
    while ($d = mysqli_fetch_assoc($doc_query)) {
        $all_docs[$d['id_pendaftaran']][$d['jenis_dokumen']] = $d['nama_file'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pendaftaran - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }
        
        /* Gaya spesifik untuk THEAD sesuai gambar */
        .table thead { 
            background-color: #2d7a32 !important; /* Warna hijau gelap */
            color: white; 
        }
        .table thead th { 
            color: #ffffff !important; /* Memastikan teks berwarna putih */
            vertical-align: middle;
            font-weight: 600;
            border: none;
            text-transform: capitalize; /* Menjaga estetika judul */
        }

        .nav-link { color: #666; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #2d7a32; color: white !important; }
        
        /* Badge Custom dengan warna pudar (Soft/Pastel) */
    .badge-pending { 
        background-color: #fff3cd !important; 
        color: #856404 !important; 
        border: 1px solid #ffeeba;
    }
    .badge-diterima { 
        background-color: #d4edda !important; /* Hijau Pudar */
        color: #155724 !important;           /* Teks Hijau Tua */
        border: 1px solid #c3e6cb;
    }
    .badge-ditolak { 
        background-color: #f8d7da !important;  /* Merah Pudar */
        color: #721c24 !important;            /* Teks Merah Tua */
        border: 1px solid #f5c6cb;
    }
    
    .badge-status {
        border-radius: 50px;
        padding: 6px 16px;
        font-weight: 600;
        text-transform: capitalize;
        display: inline-block;
    }
    </style>
</head>
<body>
    
<?php include('../admin/sidebar.php'); ?>

<div class="main-content">
    <header class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-success">Verifikasi Pendaftaran</h3>
            <p class="text-muted">Kelola status kelulusan berkas santri baru.</p>
        </div>
        <?php if(isset($_GET['status'])): ?>
            <div class="alert alert-success alert-dismissible fade show mb-0 py-2" role="alert">
                Status berhasil diperbarui!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.8rem;"></button>
            </div>
        <?php endif; ?>
    </header>

    <div class="card border-0 shadow-sm p-3 mb-4">
        <form method="GET">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama siswa..." value="<?= htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-success px-4">Cari</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th width="50" class="text-center py-3">No</th>
                        <th>Nama Siswa</th>
                        <th>Program</th>
                        <th>Review Berkas</th>
                        <th>Status Saat Ini</th>
                        <th class="text-center">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($data_pendaftaran) > 0): ?>
                        <?php $no = 1; foreach($data_pendaftaran as $row): 
                            $id_p = $row['id_pendaftaran'];
                            $docs = $all_docs[$id_p] ?? [];
                            $status = $row['status_pendaftaran']; // Menggunakan nama kolom ENUM kamu
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['nama_anak']); ?></strong><br>
                                <small class="text-muted">Ayah: <?= htmlspecialchars($row['nama_ayah']); ?></small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['program']); ?></span></td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-file-alt me-1"></i> Berkas
                                    </button>
                                    <ul class="dropdown-menu shadow border-0">
                                        <?php
                                        $labels = ['akta' => 'Akta', 'kk' => 'KK', 'ktp' => 'KTP', 'foto' => 'Foto', 'imunisasi' => 'Imunisasi'];
                                        foreach($labels as $key => $label): ?>
                                            <li>
                                                <?php if(isset($docs[$key])): ?>
                                                    <a class="dropdown-item py-2" href="../../uploads/dokumen/<?= $key ?>/<?= $docs[$key] ?>" target="_blank">
                                                        <i class="fas fa-check-circle text-success me-2"></i><?= $label ?>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="dropdown-item text-muted py-2"><i class="fas fa-times-circle text-danger me-2"></i><?= $label ?> <small>(Kosong)</small></span>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-<?= strtolower($status) ?> rounded-pill px-3 py-2">
                                    <?= $status ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group gap-2">
                                    <a href="proses_verifikasi.php?id=<?= $id_p; ?>&aksi=Diterima" 
                                       class="btn btn-sm btn-success btn-action" 
                                       onclick="return confirm('Apakah Anda yakin ingin MENERIMA pendaftaran ini?')">
                                        <i class="fas fa-check"></i> Terima
                                    </a>
                                    
                                    <a href="proses_verifikasi.php?id=<?= $id_p; ?>&aksi=Ditolak" 
                                       class="btn btn-sm btn-danger btn-action" 
                                       onclick="return confirm('Apakah Anda yakin ingin MENOLAK pendaftaran ini?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Data pendaftaran tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
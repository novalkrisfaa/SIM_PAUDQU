<?php
session_start();
include '../config/database.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// 1. PERBAIKAN: Sertakan id_user dalam SELECT
$query = "SELECT id_user, nama, email, telepon, created_at 
          FROM users 
          WHERE role = 'wali'";

if (!empty($search)) {
    $query .= " AND (nama LIKE '%$search%' OR email LIKE '%$search%' OR telepon LIKE '%$search%')";
}

$query .= " ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

$data_orangtua = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_orangtua[] = $row;
}
$total_data = count($data_orangtua);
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
        body { background-color: #f8f9fa; }
        .sidebar { width: 250px; min-height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; }
        .main-content { margin-left: 250px; padding: 30px; }
        .nav-link { color: #666; padding: 12px 20px; border-radius: 8px; margin: 4px 15px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #2d7a32; color: white !important; }
        .table thead { background-color: #2d7a32; color: white; }
    </style>
</head>
<body>

    <?php include('../admin/sidebar.php'); ?>

    <div class="main-content">
        <header class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold text-success">Akun Orang Tua</h3>
                <p class="text-muted small">Kelola data akun wali murid yang terdaftar</p>
            </div>
            <span class="badge bg-success px-3 py-2">Total: <?= $total_data; ?> Akun</span>
        </header>

        <div class="card border-0 shadow-sm p-3 mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <form action="" method="GET" class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" 
                               placeholder="Cari nama, email, atau telepon..." value="<?= htmlspecialchars($search); ?>">
                        <button type="submit" class="btn btn-success">Cari</button>
                    </form>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="cetak_pdf_wali.php" target="_blank" class="btn btn-outline-danger px-3 me-2">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Telepon</th>
                            <th class="py-3">Tanggal Daftar</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data_orangtua)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3"></i><br>
                                        Belum ada data orang tua yang ditemukan.
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($data_orangtua as $row): ?>
                            <tr>
                                <td class="px-4 text-center"><?= $no++; ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td><?= htmlspecialchars($row['telepon']); ?></td>
                                <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td class="text-center">
                                    <a href="edit_user.php?id=<?= $row['id_user']; ?>" class="btn btn-sm btn-light text-primary border">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="hapus_user.php?id=<?= $row['id_user']; ?>" 
                                       class="btn btn-sm btn-light text-danger border" 
                                       onclick="return confirm('Menghapus akun ini akan menghapus seluruh data pendaftaran, dokumen, dan pembayaran terkait. Anda yakin?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                <small class="text-muted px-2">Menampilkan <?= $total_data; ?> data</small>
            </div>
        </div>
    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
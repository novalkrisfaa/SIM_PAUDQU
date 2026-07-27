    <?php
    session_start();
    require_once('../config/database.php');

    // Proteksi Halaman
    if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'wali') {
        header("Location: ../../login.php");
        exit;
    }

    $id_user = $_SESSION['id'];

    // Ambil Data Pendaftaran & Calon Siswa
    $query = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id_user = '$id_user'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        header("Location: ../form/data_anak.php");
        exit;
    }

    $id_pendaftaran = $data['id_pendaftaran'];

    // Ambil Data Pembayaran (untuk cek timeline)
    $query_bayar = mysqli_query($conn, "SELECT status_pembayaran FROM pembayaran WHERE id_pendaftaran = '$id_pendaftaran' ORDER BY id_pembayaran DESC LIMIT 1");
    $data_bayar = mysqli_fetch_assoc($query_bayar);

    // Ambil Data Dokumen (untuk cek timeline)
    $query_dokumen = mysqli_query($conn, "SELECT id_dokumen FROM dokumen_pendaftaran WHERE id_pendaftaran = '$id_pendaftaran' LIMIT 1");
    $sudah_upload = mysqli_num_rows($query_dokumen) > 0;

    // LOGIKA STATUS WARNA
    $status_pendaftaran = $data['status_pendaftaran']; // Contoh: Menunggu, Disetujui, Ditolak
    $status_pembayaran = $data_bayar ? $data_bayar['status_pembayaran'] : 'Belum Bayar';

    $bg_pendaftaran = ($status_pendaftaran == 'Disetujui') ? 'bg-success' : (($status_pendaftaran == 'Ditolak') ? 'bg-danger' : 'bg-warning text-dark');
    $bg_pembayaran = ($status_pembayaran == 'Lunas') ? 'bg-success' : 'bg-warning text-dark';
    ?>

    <!DOCTYPE html>
    <html lang="id">
   <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Status Pendaftaran - PAUDQU Baiturrohman</title>
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../style.css"> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <style>
            /* CSS tambahan khusus halaman ini */
            body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
            /* Pastikan .main-content tidak bertabrakan dengan sidebar */
            .main-content { margin-left: 260px; padding: 40px; transition: 0.3s; }
            .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
            
            /* CSS Timeline (Gunakan yang sudah saya berikan sebelumnya) */
            .timeline { list-style: none; padding: 0; position: relative; }
            .timeline:before { content: ""; position: absolute; left: 15px; top: 0; bottom: 0; width: 2px; background: #e9ecef; }
            .timeline-item { position: relative; padding-left: 45px; margin-bottom: 25px; }
            .timeline-icon { position: absolute; left: 0; width: 32px; height: 32px; border-radius: 50%; background: #fff; border: 2px solid #e9ecef; display: flex; align-items: center; justify-content: center; z-index: 1; }
            .timeline-item.active .timeline-icon { background: #2e7d32; border-color: #2e7d32; color: #fff; }
            .timeline-item.active .timeline-content h6 { color: #2e7d32; font-weight: bold; }
            .badge-status { padding: 8px 15px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; }

            /* Responsif: Jika layar kecil, margin-left hilang */
            @media (max-width: 992px) {
                .main-content { margin-left: 0; padding: 20px; }
            }
        </style>
    </head>
    <body>

  <!-- SIDEBAR MENU -->
<div class="sidebar-wali d-flex flex-column">
    <!-- Logo -->
    <div class="sidebar-header text-center">
        <img src="../../assets/logoPaudqu.png" width="55" class="mb-2">
        <div class="fw-bold text-success">PAUDQU</div>
        <small class="text-muted">Baiturrohman</small>
    </div>

    <!-- Menu -->
    <nav class="sidebar-menu flex-grow-1">
        <a href="wali_dashboard.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == '../wali_dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>

        <a href="form/data_anak.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'form/data_anak.php' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i>
            <span>Form Pendaftaran</span>
        </a>

        <a href="dokumen/upload_dokumen.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'dokumen/upload_dokumen.php' ? 'active' : '' ?>">
            <i class="fas fa-upload"></i>
            <span>Upload Dokumen</span>
        </a>

        <a href="pembayaran/pembayaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'pembayaran/pembayaran.php' ? 'active' : '' ?>">
            <i class="fas fa-credit-card"></i>
            <span>Pembayaran</span>
        </a>

        <a href="status_pendaftaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'status_pendaftaran.php' ? 'active' : '' ?>">
            <i class="fas fa-check-square"></i>
            <span>Status Pendaftaran</span>
        </a>

        <a href="status_pembayaran.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'status_pembayaran.php' ? 'active' : '' ?>">
            <i class="fas fa-dollar-sign"></i>
            <span>Status Pembayaran</span>
        </a>

        <a href="profil.php"
           class="menu-item <?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'active' : '' ?>">
            <i class="fas fa-user"></i>
            <span>Profil</span>
        </a>
    </nav>

    <!-- Logout -->
    <div class="sidebar-footer">
        <a href="../auth/logout.php" class="btn btn-danger w-100 rounded-3 py-2">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar
        </a>
    </div>
</div>
<!-- SIDEBAR SELESAI -->

    <div class="main-content" style="margin-left: 250px; padding: 20px;">
        <h3 class="fw-bold mb-4" style="color: #4b8a5f;">Status Pendaftaran</h3>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card card-custom p-4 mb-3">
                    <p class="text-muted small mb-2">Status Pendaftaran</p>
                    <div><span class="badge-status <?= $bg_pendaftaran ?>"><?= $status_pendaftaran ?></span></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-custom p-4 mb-3">
                    <p class="text-muted small mb-2">Status Pembayaran</p>
                    <div><span class="badge-status <?= $bg_pembayaran ?> text-white"><?= $status_pembayaran ?></span></div>
                </div>
            </div>
        </div>

        <div class="card card-custom p-4 mb-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-user-grad me-2 text-success"></i> Data Calon Siswa</h6>
            <div class="row">
                <div class="col-sm-4 text-muted">Nama:</div>
                <div class="col-sm-8 fw-bold"><?= $data['nama_anak'] ?></div>
                <div class="col-sm-4 text-muted mt-2">Program:</div>
                <div class="col-sm-8 fw-bold text-success"><?= $data['program'] ?></div>
            </div>
        </div>

        <div class="card card-custom p-4">
            <h6 class="fw-bold mb-4"><i class="fas fa-tasks me-2 text-success"></i> Timeline Pendaftaran</h6>
            <div class="timeline">
                <div class="timeline-item active">
                    <div class="timeline-icon"><i class="fas fa-check"></i></div>
                    <div class="timeline-content">
                        <h6>Form Pendaftaran Diisi</h6>
                        <p class="small text-muted">Selesai pada <?= date('d/m/Y', strtotime($data['tanggal_daftar'])) ?></p>
                    </div>
                </div>

                <div class="timeline-item <?= $sudah_upload ? 'active' : '' ?>">
                    <div class="timeline-icon"><i class="fas <?= $sudah_upload ? 'fa-check' : 'fa-circle' ?>"></i></div>
                    <div class="timeline-content">
                        <h6>Dokumen Diupload</h6>
                        <p class="small text-muted"><?= $sudah_upload ? 'Dokumen sudah diterima sistem' : 'Belum ada dokumen yang diupload' ?></p>
                    </div>
                </div>

                <?php $sudah_bayar = ($data_bayar); ?>
                <div class="timeline-item <?= $sudah_bayar ? 'active' : '' ?>">
                    <div class="timeline-icon"><i class="fas <?= $sudah_bayar ? 'fa-check' : 'fa-circle' ?>"></i></div>
                    <div class="timeline-content">
                        <h6>Bukti Pembayaran Diupload</h6>
                        <p class="small text-muted"><?= $sudah_bayar ? 'Bukti bayar sedang antri untuk diverifikasi' : 'Segera lakukan pembayaran' ?></p>
                    </div>
                </div>

                <?php $verified = ($status_pembayaran == 'Lunas'); ?>
                <div class="timeline-item <?= $verified ? 'active' : '' ?>">
                    <div class="timeline-icon"><i class="fas <?= $verified ? 'fa-check' : 'fa-circle' ?>"></i></div>
                    <div class="timeline-content">
                        <h6>Pembayaran Diverifikasi</h6>
                        <p class="small text-muted">Admin akan mencocokkan mutasi bank</p>
                    </div>
                </div>

                <?php $approved = ($status_pendaftaran == 'Disetujui'); ?>
                <div class="timeline-item <?= $approved ? 'active' : '' ?>">
                    <div class="timeline-icon"><i class="fas <?= $approved ? 'fa-check' : 'fa-circle' ?>"></i></div>
                    <div class="timeline-content">
                        <h6>Pendaftaran Disetujui</h6>
                        <p class="small text-muted">Selamat bergabung di PAUDQU Baiturrohman!</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert mt-4 p-3 border-0 shadow-sm" style="background-color: #fff3cd; color: #856404; border-radius: 12px;">
            <i class="fas fa-hourglass-half me-2"></i> 
            Pendaftaran Anda sedang dalam proses verifikasi oleh admin. Mohon tunggu maksimal 3 hari kerja.
        </div>
    </div>

    </body>
    </html>
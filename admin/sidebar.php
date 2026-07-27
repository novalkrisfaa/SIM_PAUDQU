<div class="sidebar d-flex flex-column">
    <div class="p-4 text-center">
        <img src="../assets/logoPaudqu.png" width="50" class="mb-2">
        <h6 class="fw-bold text-success mb-0">PAUDQU</h6>
        <small class="text-muted">Baiturrohman</small>
    </div>
    
    <nav class="nav flex-column mt-2">
        <a href="admin_dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-th-large me-2"></i> Dashboard
        </a>
        <a href="akun_orangtua.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'akun_orangtua.php' ? 'active' : '' ?>">
            <i class="fas fa-users me-2"></i> Akun Orang Tua
        </a>
        <a href="data_siswa.php" class="nav-link"><i class="fas fa-file-alt me-2"></i> Data Siswa</a>
        <a href="verifikasi_pendaftaran.php" class="nav-link"><i class="fas fa-check-circle me-2"></i> Verifikasi Pendaftaran</a>
        <a href="verifikasi_pembayaran.php" class="nav-link"><i class="fas fa-dollar-sign me-2"></i> Verifikasi Pembayaran</a>
        <a href="admin_laporan.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i> Laporan</a>
    </nav>

    <div class="mt-auto p-4">
        <a href="../auth/logout.php" class="btn btn-danger w-100 rounded-pill py-2">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar
        </a>
    </div>
</div>
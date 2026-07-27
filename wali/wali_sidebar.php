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
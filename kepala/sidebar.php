<div class="sidebar d-flex flex-column">
    <div class="p-4 text-center">
        <img src="../assets/logoPaudqu.png" width="50" class="mb-2">
        <h6 class="fw-bold text-success mb-0">PAUDQU</h6>
        <small class="text-muted">Baiturrohman</small>
    </div>
    
    <nav class="nav flex-column mt-2">
        <a href="kepala_dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'kepala_dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-th-large me-2"></i> Dashboard
        </a>
        <a href="kepala_laporan.php" class="nav-link"><i class="fas fa-chart-bar me-2"></i> Laporan</a>
    </nav>
    <div class="mt-auto p-4">
        <a href="../auth/logout.php" class="btn btn-danger w-100 rounded-pill py-2">
            <i class="fas fa-sign-out-alt me-2"></i> Keluar
        </a>
    </div>
</div>
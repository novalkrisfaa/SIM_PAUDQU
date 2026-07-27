<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB | PAUDQU Baiturrohman</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/logoPaudqu.png" width="45" class="me-2" alt="Logo" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3534/3534033.png'">
            <div class="d-flex flex-column">
                <span class="brand-title">PAUDQU Baiturrohman</span>
                <span class="brand-subtitle">Mekarwangi, Lembang</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3">
                <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="#info">Info Pendaftaran</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="https://wa.me/6282111006474">Kontak WhatsApp</a></li>
            </ul>
            <a href="auth/login.php" class="btn btn-masuk px-4 py-2 shadow-sm">Masuk</a>
        </div>
    </div>
</nav>

<section id="beranda" class="hero">
    <div class="container">
        <h1>PAUDQU Baiturrohman</h1>
        <p>Mendidik dengan Hati, Membentuk Generasi Islami</p>
        <div class="hero-buttons">
            <a href="register.php" class="btn-primary">Daftar Sekarang</a>
            <a href="#tentang" class="btn-secondary">Pelajari Lebih Lanjut</a>
        </div>
    </div>
</section>

<section id="info" class="info-container">
    <div class="info-card">
        <div class="icon-circle">
            <i class="fa-regular fa-calendar-days"></i>
        </div>
        <h3>Periode Pendaftaran</h3>
        <p>1 Juni - 30 Juli 2026</p>
    </div>
    <div class="info-card" style="border-bottom: 4px solid #2d7a32;">
        <div class="icon-circle">
            <i class="fa-solid fa-phone"></i>
        </div>
        <h3>Biaya Administrasi</h3>
        <p>Rp 100.000</p>
    </div>
    <div class="info-card">
        <div class="icon-circle">
            <i class="fa-solid fa-location-dot"></i>
        </div>
        <h3>Lokasi</h3>
        <p>Mekarwangi, Lembang</p>
    </div>
</section>

<section id="tentang" class="visi-section">
    <div class="container">
        <div class="icon-circle large-icon mx-auto">
            <i class="fa-regular fa-star"></i>
        </div>
        <h2>Visi Kami</h2>
        <p class="visi-text italic">
            "Menjadi lembaga pendidikan anak usia dini yang islami, ramah anak, dan berkarakter."
        </p>

        <h2 class="mt-5">Misi Kami</h2>
        <div class="row g-4 mt-2 justify-content-center">
            <div class="col-md-5">
                <div class="misi-card d-flex align-items-center">
                    <i class="fa-solid fa-book-open me-3"></i>
                    <span>Membentuk karakter islami sejak dini</span>
                </div>
            </div>
            <div class="col-md-5">
                <div class="misi-card d-flex align-items-center">
                    <i class="fa-regular fa-star me-3"></i>
                    <span>Mengembangkan kreativitas anak</span>
                </div>
            </div>
            <div class="col-md-5">
                <div class="misi-card d-flex align-items-center">
                    <i class="fa-regular fa-heart me-3"></i>
                    <span>Menanamkan akhlak mulia</span>
                </div>
            </div>
            <div class="col-md-5">
                <div class="misi-card d-flex align-items-center">
                    <i class="fa-solid fa-users me-3"></i>
                    <span>Memberikan lingkungan belajar yang aman dan nyaman</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="slogan-banner py-5 text-center">
    <div class="container">
        <i class="fa-regular fa-star icon-star mb-3"></i>
        <h2>"Mendidik dengan Hati, Membentuk Generasi Islami"</h2>
    </div>
</section>

<footer class="footer-section py-3 bg-dark text-white">
    <div class="container text-center">
        <p class="mb-1 small"><strong>Disusun oleh Kelompok 1 MBO - STMIK Mardira Indonesia</strong></p>
        <div class="row mt-3 justify-content-center flex-nowrap">
            <div class="col-auto small text-light">Khidir Zulkarnain Alfaruq - 23110447</div>
            <div class="col-auto small text-light">Noval Krisfa Albani - 23110393</div>
            <div class="col-auto small text-light">Fatwaril Futra Fauzan - 23110437</div>
            <div class="col-auto small text-light">M. Dhafin El Hakim - 23110426</div>
            <div class="col-auto small text-light">Syahril Manaril Arham - 23110427</div>
            <div class="col-auto small text-light">Rizki Akbar Sidiq - 23110430</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DarahPeduli - Setetes Darah, Sejuta Harapan</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg clay-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand text-red fw-bold" href="index.php">
                <i class="fa-solid fa-droplet me-2"></i>DarahPeduli
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="jadwal.php">Jadwal Donor</a></li>
                    <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="stok.php">Stok Darah</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link clay-btn-primary ms-lg-3 text-white" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Setetes Darah,<br>Sejuta Harapan</h1>
                    <p class="hero-subtitle">Mari bergabung bersama DarahPeduli untuk menyelamatkan nyawa mereka yang membutuhkan. Donor darah Anda adalah anugerah terbesar bagi kehidupan.</p>
                    <a href="jadwal.php" class="btn clay-btn-primary me-3 text-white"><i class="fa-solid fa-calendar-alt me-2"></i>Jadwal Donor Terdekat</a>
                    <a href="tentang.php" class="btn clay-btn-green"><i class="fa-solid fa-info-circle me-2"></i>Pelajari Lebih Lanjut</a>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <div class="d-inline-block">
                        <img src="assets/img/logo.png" alt="DarahPeduli Logo" class="img-fluid" style="max-height: 500px; object-fit: contain; mix-blend-mode: multiply;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="clay-card h-100">
                        <i class="fa-solid fa-heart-pulse fa-3x text-red mb-3"></i>
                        <h4 class="fw-bold">Selamatkan Nyawa</h4>
                        <p>Setiap kantong darah dapat menyelamatkan hingga tiga nyawa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="clay-card h-100">
                        <i class="fa-solid fa-hand-holding-medical fa-3x text-green mb-3"></i>
                        <h4 class="fw-bold">Bantu Sesama</h4>
                        <p>Aksi kecil Anda berdampak besar bagi kesehatan masyarakat.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="clay-card h-100">
                        <i class="fa-solid fa-user-doctor fa-3x text-red mb-3"></i>
                        <h4 class="fw-bold">Baik Untuk Kesehatan</h4>
                        <p>Donor darah secara rutin dapat menjaga kesehatan jantung Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="clay-footer text-center">
        <div class="container">
            <p class="mb-0 fw-medium">&copy; <?= date('Y'); ?> DarahPeduli. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS (optional) -->
    <script src="assets/js/main.js"></script>
</body>
</html>

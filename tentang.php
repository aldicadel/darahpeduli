<?php
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - DarahPeduli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="padding-top: 100px;">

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
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active" href="tentang.php">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="jadwal.php">Jadwal Donor</a></li>
                    <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="stok.php">Stok Darah</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link clay-btn-primary ms-lg-3 text-white" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold text-red">Tentang DarahPeduli</h2>
                <p class="text-muted">Mengenal lebih dekat misi kami dalam aksi kemanusiaan.</p>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="clay-card h-100">
                    <h4 class="text-red fw-bold mb-3"><i class="fa-solid fa-bullseye me-2"></i>Visi Kami</h4>
                    <p>Menjadi platform utama yang menghubungkan para pendonor darah sukarela dengan pasien yang membutuhkan, memastikan ketersediaan pasokan darah yang aman dan memadai setiap saat untuk kemanusiaan.</p>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="clay-card h-100">
                    <h4 class="text-green fw-bold mb-3"><i class="fa-solid fa-rocket me-2"></i>Misi Kami</h4>
                    <ul class="mb-0">
                        <li class="mb-2">Meningkatkan kesadaran masyarakat tentang pentingnya donor darah.</li>
                        <li class="mb-2">Mempermudah akses informasi jadwal dan lokasi kegiatan donor darah.</li>
                        <li class="mb-2">Menyediakan transparansi data stok darah secara real-time.</li>
                        <li>Memfasilitasi komunikasi yang efektif antara pengurus, pendonor, dan masyarakat umum.</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="row mt-5 text-center">
            <div class="col-12">
                <div class="clay-card">
                    <h4 class="fw-bold mb-4">Slogan Kami</h4>
                    <h2 class="text-red fst-italic">"Setetes Darah, Sejuta Harapan."</h2>
                    <p class="mt-3 text-muted">Kami percaya bahwa satu tindakan kecil dapat membawa perubahan besar bagi orang lain.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="clay-footer text-center mt-auto">
        <div class="container">
            <p class="mb-0 fw-medium">&copy; <?= date('Y'); ?> DarahPeduli. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

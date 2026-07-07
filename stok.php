<?php
require_once 'config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM stok_darah ORDER BY golongan_darah ASC, rhesus ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Darah - DarahPeduli</title>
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
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="jadwal.php">Jadwal Donor</a></li>
                    <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
                    <li class="nav-item"><a class="nav-link active" href="stok.php">Stok Darah</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link clay-btn-primary ms-lg-3 text-white" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 min-vh-100">
        <div class="row mb-5 text-center">
            <div class="col-12">
                <h2 class="fw-bold text-red"><i class="fa-solid fa-droplet me-2"></i>Ketersediaan Stok Darah</h2>
                <p class="text-muted">Data ketersediaan stok darah saat ini. Diperbarui secara berkala.</p>
            </div>
        </div>

        <div class="row justify-content-center g-4">
            <?php 
            $last_update = '';
            if(mysqli_num_rows($query) > 0) { 
                while($data = mysqli_fetch_assoc($query)) { 
                    $last_update = $data['tanggal_update'];
            ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="clay-card h-100 text-center">
                        <div class="bg-red text-white rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                            <h2 class="mb-0 fw-bold"><?= $data['golongan_darah']; ?><?= $data['rhesus']; ?></h2>
                        </div>
                        <h5 class="fw-bold text-muted mb-1">Stok Tersedia</h5>
                        <h3 class="fw-bold text-red"><?= $data['jumlah']; ?> <small class="fs-6 text-muted">Kantong</small></h3>
                    </div>
                </div>
            <?php } 
            } else { ?>
                <div class="col-12 text-center">
                    <h5 class="text-muted">Data stok darah belum tersedia.</h5>
                </div>
            <?php } ?>
        </div>
        
        <?php if($last_update != '') { ?>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <p class="text-muted small"><i class="fa-solid fa-clock-rotate-left me-1"></i> Terakhir diperbarui: <?= date('d M Y H:i', strtotime($last_update)); ?></p>
            </div>
        </div>
        <?php } ?>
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

<?php
require_once 'config/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM kegiatan ORDER BY tanggal ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Donor - DarahPeduli</title>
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
                    <li class="nav-item"><a class="nav-link active" href="jadwal.php">Jadwal Donor</a></li>
                    <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="stok.php">Stok Darah</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link clay-btn-primary ms-lg-3 text-white" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 min-vh-100">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-red"><i class="fa-solid fa-calendar-days me-2"></i>Jadwal Kegiatan Donor Darah</h2>
                <p class="text-muted">Temukan lokasi kegiatan donor darah terdekat dan mari berpartisipasi.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php if(mysqli_num_rows($query) > 0) { 
                while($data = mysqli_fetch_assoc($query)) { ?>
                <div class="col-md-6 col-lg-4">
                    <div class="clay-card h-100 d-flex flex-column">
                        <?php if(!empty($data['gambar']) && file_exists("assets/uploads/".$data['gambar'])) { ?>
                            <img src="assets/uploads/<?= $data['gambar']; ?>" class="img-fluid rounded mb-3" alt="<?= $data['judul']; ?>" style="height: 200px; object-fit: cover;">
                        <?php } else { ?>
                            <div class="bg-light rounded mb-3 d-flex justify-content-center align-items-center text-muted" style="height: 200px;">
                                <i class="fa-solid fa-image fa-3x"></i>
                            </div>
                        <?php } ?>
                        <h5 class="fw-bold"><?= $data['judul']; ?></h5>
                        <p class="small text-muted mb-2"><i class="fa-solid fa-calendar text-red me-2"></i><?= date('d M Y', strtotime($data['tanggal'])); ?></p>
                        <p class="small text-muted mb-3"><i class="fa-solid fa-location-dot text-red me-2"></i><?= $data['lokasi']; ?></p>
                        <p class="flex-grow-1"><?= substr($data['deskripsi'], 0, 100); ?>...</p>
                        <a href="kontak.php" class="btn clay-btn-primary mt-auto text-white">Ikut Serta</a>
                    </div>
                </div>
            <?php } 
            } else { ?>
                <div class="col-12 text-center py-5">
                    <h5 class="text-muted">Belum ada jadwal kegiatan donor darah saat ini.</h5>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="clay-footer text-center">
        <div class="container">
            <p class="mb-0 fw-medium">&copy; <?= date('Y'); ?> DarahPeduli. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

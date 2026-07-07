<?php
require_once 'config/koneksi.php';

$pesan_sukses = '';
$pesan_error = '';

if(isset($_POST['kirim'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);
    
    $query = mysqli_query($koneksi, "INSERT INTO laporan (nama_pengirim, email, pesan) VALUES ('$nama', '$email', '$pesan')");
    
    if($query) {
        $pesan_sukses = "Pesan Anda berhasil dikirim. Terima kasih atas laporannya.";
    } else {
        $pesan_error = "Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - DarahPeduli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                    <li class="nav-item"><a class="nav-link" href="stok.php">Stok Darah</a></li>
                    <li class="nav-item"><a class="nav-link active" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link clay-btn-primary ms-lg-3 text-white" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 min-vh-100">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center mb-5">
                <h2 class="fw-bold text-red"><i class="fa-solid fa-envelope me-2"></i>Hubungi Kami</h2>
                <p class="text-muted">Punya pertanyaan, laporan, atau ingin bergabung sebagai sukarelawan? Kirimkan pesan Anda melalui form di bawah ini.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="clay-card">
                    <form action="" method="POST">
                        <div class="mb-4">
                            <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="clay-input" id="nama" name="nama" required placeholder="Masukkan nama Anda">
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">Alamat Email</label>
                            <input type="email" class="clay-input" id="email" name="email" required placeholder="nama@email.com">
                        </div>
                        <div class="mb-4">
                            <label for="pesan" class="form-label fw-bold">Pesan / Laporan</label>
                            <textarea class="clay-input" id="pesan" name="pesan" rows="5" required placeholder="Tuliskan pesan Anda di sini..."></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" name="kirim" class="clay-btn-primary"><i class="fa-solid fa-paper-plane me-2"></i>Kirim Pesan</button>
                        </div>
                    </form>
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
    
    <?php if($pesan_sukses != '') { ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= $pesan_sukses; ?>',
            confirmButtonColor: '#97000e'
        });
    </script>
    <?php } ?>
    
    <?php if($pesan_error != '') { ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?= $pesan_error; ?>',
            confirmButtonColor: '#97000e'
        });
    </script>
    <?php } ?>
</body>
</html>

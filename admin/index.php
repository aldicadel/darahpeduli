<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<?php
// Ambil data untuk dashboard
$q_pendonor = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendonor");
$total_pendonor = mysqli_fetch_assoc($q_pendonor)['total'];

$q_kegiatan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kegiatan");
$total_kegiatan = mysqli_fetch_assoc($q_kegiatan)['total'];

$q_berita = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM berita");
$total_berita = mysqli_fetch_assoc($q_berita)['total'];

$q_stok = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM stok_darah");
$total_stok = mysqli_fetch_assoc($q_stok)['total'];

$q_laporan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM laporan");
$total_laporan = mysqli_fetch_assoc($q_laporan)['total'];

// Ambil data stok darah per golongan untuk chart
$q_stok_chart = mysqli_query($koneksi, "SELECT golongan_darah, rhesus, jumlah FROM stok_darah");
$labels = [];
$data_stok = [];
while($row = mysqli_fetch_assoc($q_stok_chart)){
    $labels[] = $row['golongan_darah'].$row['rhesus'];
    $data_stok[] = $row['jumlah'];
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Dashboard</h2>
        <span class="text-muted">Selamat datang, <?= $_SESSION['admin_nama']; ?></span>
    </div>

    <!-- Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-lg">
            <div class="clay-card-white h-100 border-start border-danger border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Pendonor</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_pendonor; ?></h3>
                    </div>
                    <div class="bg-light rounded p-3 text-danger">
                        <i class="fa-solid fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-lg">
            <div class="clay-card-white h-100 border-start border-success border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Kegiatan</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_kegiatan; ?></h3>
                    </div>
                    <div class="bg-light rounded p-3 text-success">
                        <i class="fa-solid fa-calendar-days fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg">
            <div class="clay-card-white h-100 border-start border-primary border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Berita</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_berita; ?></h3>
                    </div>
                    <div class="bg-light rounded p-3 text-primary">
                        <i class="fa-solid fa-newspaper fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg">
            <div class="clay-card-white h-100 border-start border-danger border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Stok Darah</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_stok; ?></h3>
                    </div>
                    <div class="bg-light rounded p-3 text-danger">
                        <i class="fa-solid fa-droplet fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg">
            <div class="clay-card-white h-100 border-start border-warning border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Laporan</h6>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_laporan; ?></h3>
                    </div>
                    <div class="bg-light rounded p-3 text-warning">
                        <i class="fa-solid fa-envelope fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row">
        <div class="col-12">
            <div class="clay-card-white">
                <h5 class="fw-bold mb-4">Grafik Stok Darah</h5>
                <div style="height: 300px;">
                    <canvas id="stokChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById('stokChart').getContext('2d');
    var stokChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels); ?>,
            datasets: [{
                label: 'Jumlah Stok (Kantong)',
                data: <?= json_encode($data_stok); ?>,
                backgroundColor: 'rgba(151, 0, 14, 0.7)',
                borderColor: 'rgba(151, 0, 14, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>

<?php
include 'includes/header.php';
include 'includes/sidebar.php';

// Hapus Data
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM laporan WHERE id='$id'");
    echo "<script>Swal.fire('Berhasil!', 'Pesan/Laporan dihapus.', 'success').then(() => { window.location='laporan.php'; });</script>";
}

$query_data = mysqli_query($koneksi, "SELECT * FROM laporan ORDER BY tanggal DESC");
?>

<div class="container-fluid d-print-none">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Kotak Pesan & Laporan</h2>
        <button class="btn btn-secondary" onclick="window.print()">
            <i class="fa-solid fa-print me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="clay-table-wrapper p-3">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Pengirim</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query_data)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                    <td><?= $row['nama_pengirim']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= nl2br($row['pesan']); ?></td>
                    <td>
                        <a href="laporan.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pesan ini?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tampilan Khusus Print -->
<div class="d-none d-print-block p-4">
    <div class="text-center mb-4 border-bottom pb-3">
        <h2 class="fw-bold text-danger">DarahPeduli</h2>
        <h4>Laporan Pesan dan Masukan Masyarakat</h4>
        <p>Tanggal Cetak: <?= date('d M Y H:i'); ?></p>
    </div>
    
    <table class="table table-bordered border-dark">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pengirim</th>
                <th>Email</th>
                <th>Pesan / Laporan</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Query ulang untuk tampilan print agar sinkron
            $q_print = mysqli_query($koneksi, "SELECT * FROM laporan ORDER BY tanggal DESC");
            $no_print = 1;
            while($row_p = mysqli_fetch_assoc($q_print)) { ?>
            <tr>
                <td><?= $no_print++; ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row_p['tanggal'])); ?></td>
                <td><?= $row_p['nama_pengirim']; ?></td>
                <td><?= $row_p['email']; ?></td>
                <td><?= nl2br($row_p['pesan']); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<style>
    @media print {
        body { background: white; margin: 0; padding: 0; }
        .clay-sidebar, .navbar, .clay-table-wrapper { display: none !important; }
        .d-print-none { display: none !important; }
        .d-print-block { display: block !important; }
        .table-bordered { border: 1px solid black !important; }
        .table-bordered th, .table-bordered td { border: 1px solid black !important; }
    }
</style>

<?php include 'includes/footer.php'; ?>

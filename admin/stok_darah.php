<?php
include 'includes/header.php';
include 'includes/sidebar.php';

// Update Stok
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $jumlah = $_POST['jumlah'];
    
    $query = mysqli_query($koneksi, "UPDATE stok_darah SET jumlah='$jumlah' WHERE id='$id'");
    
    if($query) echo "<script>Swal.fire('Berhasil!', 'Stok darah berhasil diupdate.', 'success').then(() => { window.location='stok_darah.php'; });</script>";
}

$query_data = mysqli_query($koneksi, "SELECT * FROM stok_darah ORDER BY golongan_darah ASC, rhesus ASC");
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Manajemen Stok Darah</h2>
    </div>

    <div class="clay-table-wrapper p-3">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Golongan Darah</th>
                    <th>Rhesus</th>
                    <th>Jumlah (Kantong)</th>
                    <th>Terakhir Diupdate</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query_data)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><span class="badge bg-danger fs-6"><?= $row['golongan_darah']; ?></span></td>
                    <td><?= $row['rhesus']; ?></td>
                    <td class="fw-bold fs-5 text-red"><?= $row['jumlah']; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal_update'])); ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>"><i class="fa-solid fa-edit me-1"></i> Update Stok</button>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Update Stok: <?= $row['golongan_darah'].$row['rhesus']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body text-center">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <h1 class="text-danger mb-3"><i class="fa-solid fa-droplet"></i></h1>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Jumlah Kantong</label>
                                        <input type="number" class="form-control form-control-lg text-center fw-bold" name="jumlah" value="<?= $row['jumlah']; ?>" min="0" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="update" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

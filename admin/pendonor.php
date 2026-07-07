<?php
include 'includes/header.php';
include 'includes/sidebar.php';

// Hapus Data
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pendonor WHERE id='$id'");
    echo "<script>Swal.fire('Berhasil!', 'Data pendonor dihapus.', 'success').then(() => { window.location='pendonor.php'; });</script>";
}

// Tambah Data
if(isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $gol_darah = $_POST['golongan_darah'];
    $rhesus = $_POST['rhesus'];
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $tanggal = $_POST['tanggal_donor_terakhir'];
    
    $query = mysqli_query($koneksi, "INSERT INTO pendonor (nama, golongan_darah, rhesus, no_hp, alamat, tanggal_donor_terakhir) VALUES ('$nama', '$gol_darah', '$rhesus', '$no_hp', '$alamat', '$tanggal')");
    
    if($query) echo "<script>Swal.fire('Berhasil!', 'Data pendonor ditambahkan.', 'success').then(() => { window.location='pendonor.php'; });</script>";
}

// Edit Data
if(isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $gol_darah = $_POST['golongan_darah'];
    $rhesus = $_POST['rhesus'];
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $tanggal = $_POST['tanggal_donor_terakhir'];
    
    $query = mysqli_query($koneksi, "UPDATE pendonor SET nama='$nama', golongan_darah='$gol_darah', rhesus='$rhesus', no_hp='$no_hp', alamat='$alamat', tanggal_donor_terakhir='$tanggal' WHERE id='$id'");
    
    if($query) echo "<script>Swal.fire('Berhasil!', 'Data pendonor diupdate.', 'success').then(() => { window.location='pendonor.php'; });</script>";
}

$query_data = mysqli_query($koneksi, "SELECT * FROM pendonor ORDER BY id DESC");
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Data Pendonor</h2>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="fa-solid fa-plus me-2"></i> Tambah Pendonor
        </button>
    </div>

    <div class="clay-table-wrapper p-3">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Gol. Darah</th>
                    <th>Rhesus</th>
                    <th>No HP</th>
                    <th>Tgl Donor Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query_data)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><span class="badge bg-danger"><?= $row['golongan_darah']; ?></span></td>
                    <td><?= $row['rhesus']; ?></td>
                    <td><?= $row['no_hp']; ?></td>
                    <td><?= empty($row['tanggal_donor_terakhir']) ? '-' : date('d/m/Y', strtotime($row['tanggal_donor_terakhir'])); ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>"><i class="fa-solid fa-edit"></i></button>
                        <a href="pendonor.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Pendonor</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama" value="<?= $row['nama']; ?>" required>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">Golongan Darah</label>
                                            <select class="form-select" name="golongan_darah" required>
                                                <option <?= ($row['golongan_darah']=='A')?'selected':''; ?> value="A">A</option>
                                                <option <?= ($row['golongan_darah']=='B')?'selected':''; ?> value="B">B</option>
                                                <option <?= ($row['golongan_darah']=='AB')?'selected':''; ?> value="AB">AB</option>
                                                <option <?= ($row['golongan_darah']=='O')?'selected':''; ?> value="O">O</option>
                                            </select>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Rhesus</label>
                                            <select class="form-select" name="rhesus" required>
                                                <option <?= ($row['rhesus']=='+')?'selected':''; ?> value="+">Positif (+)</option>
                                                <option <?= ($row['rhesus']=='-')?'selected':''; ?> value="-">Negatif (-)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">No HP</label>
                                        <input type="text" class="form-control" name="no_hp" value="<?= $row['no_hp']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" name="alamat" required><?= $row['alamat']; ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Donor Terakhir</label>
                                        <input type="date" class="form-control" name="tanggal_donor_terakhir" value="<?= $row['tanggal_donor_terakhir']; ?>">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="edit" class="btn btn-primary">Simpan Perubahan</button>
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

<!-- Tambah Modal -->
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pendonor Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Golongan Darah</label>
                            <select class="form-select" name="golongan_darah" required>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label">Rhesus</label>
                            <select class="form-select" name="rhesus" required>
                                <option value="+">Positif (+)</option>
                                <option value="-">Negatif (-)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" class="form-control" name="no_hp" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" name="alamat" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Donor Terakhir</label>
                        <input type="date" class="form-control" name="tanggal_donor_terakhir">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

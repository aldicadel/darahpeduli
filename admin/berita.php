<?php
include 'includes/header.php';
include 'includes/sidebar.php';

// Hapus Data
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $q_gambar = mysqli_query($koneksi, "SELECT gambar FROM berita WHERE id='$id'");
    $gambar_lama = mysqli_fetch_assoc($q_gambar)['gambar'];
    if($gambar_lama != '' && file_exists("../assets/uploads/".$gambar_lama)) {
        unlink("../assets/uploads/".$gambar_lama);
    }
    
    mysqli_query($koneksi, "DELETE FROM berita WHERE id='$id'");
    echo "<script>Swal.fire('Berhasil!', 'Data berita dihapus.', 'success').then(() => { window.location='berita.php'; });</script>";
}

// Tambah Data
if(isset($_POST['tambah'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $konten = mysqli_real_escape_string($koneksi, $_POST['konten']);
    $tanggal = $_POST['tanggal'];
    
    // Upload Gambar
    $nama_file = '';
    if($_FILES['gambar']['name'] != '') {
        $nama_file = time() . '_' . $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../assets/uploads/".$nama_file);
    }
    
    $query = mysqli_query($koneksi, "INSERT INTO berita (judul, konten, tanggal, gambar) VALUES ('$judul', '$konten', '$tanggal', '$nama_file')");
    
    if($query) echo "<script>Swal.fire('Berhasil!', 'Berita ditambahkan.', 'success').then(() => { window.location='berita.php'; });</script>";
}

// Edit Data
if(isset($_POST['edit'])) {
    $id = $_POST['id'];
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $konten = mysqli_real_escape_string($koneksi, $_POST['konten']);
    $tanggal = $_POST['tanggal'];
    $gambar_lama = $_POST['gambar_lama'];
    
    $nama_file = $gambar_lama;
    if($_FILES['gambar']['name'] != '') {
        if($gambar_lama != '' && file_exists("../assets/uploads/".$gambar_lama)) {
            unlink("../assets/uploads/".$gambar_lama);
        }
        $nama_file = time() . '_' . $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../assets/uploads/".$nama_file);
    }
    
    $query = mysqli_query($koneksi, "UPDATE berita SET judul='$judul', konten='$konten', tanggal='$tanggal', gambar='$nama_file' WHERE id='$id'");
    
    if($query) echo "<script>Swal.fire('Berhasil!', 'Data berita diupdate.', 'success').then(() => { window.location='berita.php'; });</script>";
}

$query_data = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC");
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Data Berita</h2>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="fa-solid fa-plus me-2"></i> Tambah Berita
        </button>
    </div>

    <div class="clay-table-wrapper p-3">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul Berita</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($row = mysqli_fetch_assoc($query_data)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <?php if($row['gambar'] != '') { ?>
                            <img src="../assets/uploads/<?= $row['gambar']; ?>" width="60" class="img-thumbnail">
                        <?php } else { echo '-'; } ?>
                    </td>
                    <td><?= $row['judul']; ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>"><i class="fa-solid fa-edit"></i></button>
                        <a href="berita.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus berita ini?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Berita</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                    <input type="hidden" name="gambar_lama" value="<?= $row['gambar']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Judul Berita</label>
                                        <input type="text" class="form-control" name="judul" value="<?= $row['judul']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Konten</label>
                                        <textarea class="form-control" name="konten" rows="5" required><?= $row['konten']; ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal</label>
                                        <input type="date" class="form-control" name="tanggal" value="<?= $row['tanggal']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ganti Gambar (Opsional)</label>
                                        <input type="file" class="form-control" name="gambar" accept="image/*">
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
                <h5 class="modal-title">Tambah Berita Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Berita</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten</label>
                        <textarea class="form-control" name="konten" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*">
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

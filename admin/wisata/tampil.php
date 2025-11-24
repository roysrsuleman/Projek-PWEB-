<?php
// 1. Sertakan file koneksi & cek login
include '../cek_login.php';
include '../koneksi.php';

// 2. Set Judul Halaman
$page_title = 'Kelola Tempat Wisata';

// 3. Panggil Header Template
include '../includes/header_admin.php';
?>

<h1 class="h3 mb-4 text-gray-800"><?php echo $page_title; ?></h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Tempat Wisata</h6>
        <a href="tambah.php" class="btn btn-primary btn-icon-split btn-sm">
            <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
            <span class="text">Tambah Wisata</span>
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="15%">Foto</th>
                        <th>Nama Wisata</th>
                        <th>Kategori</th>
                        <th>Alamat</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT tw.*, k.nama_kategori 
                            FROM tempat_wisata AS tw
                            JOIN kategori AS k ON tw.id_kategori = k.id_kategori
                            ORDER BY tw.nama_wisata ASC";
                    $query = mysqli_query($koneksi, $sql);
                    $nomor = 1;

                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_assoc($query)) {
                    ?>
                            <tr>
                                <td><?php echo $nomor++; ?></td>
                                <td>
                                    <?php if (!empty($data['foto_utama'])) { ?>
                                        <img src="../../assets/uploads/<?php echo htmlspecialchars($data['foto_utama']); ?>" 
                                             width="100" class="img-thumbnail" alt="Foto">
                                    <?php } else { ?>
                                        <span class="badge badge-secondary">No Image</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlspecialchars($data['nama_wisata']); ?></td>
                                <td><span class="badge badge-info"><?php echo htmlspecialchars($data['nama_kategori']); ?></span></td>
                                <td><small><?php echo htmlspecialchars($data['alamat']); ?></small></td>
                                <td>
                                    <a href="../galeri/tampil.php?id_wisata=<?php echo $data['id_wisata']; ?>" class="btn btn-info btn-circle btn-sm" title="Galeri">
                                        <i class="fas fa-images"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $data['id_wisata']; ?>" class="btn btn-warning btn-circle btn-sm" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="proses.php?aksi=hapus&id=<?php echo $data['id_wisata']; ?>" 
                                       class="btn btn-danger btn-circle btn-sm" title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus data ini?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Belum ada data wisata.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
include '../includes/footer_admin.php';
?>

<script>
// Panggil plugin DataTables
$(document).ready(function() {
  $('#dataTable').DataTable(); // Pastikan ID tabel Anda adalah "dataTable"
});
</script>
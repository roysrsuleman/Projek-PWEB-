<?php
// 1. Sertakan file koneksi & cek login
include '../cek_login.php';
include '../koneksi.php';

// 2. Validasi ID & Ambil Data Wisata
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: tampil.php?pesan=id_tidak_valid');
    exit;
}
$id_wisata = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql_wisata = "SELECT * FROM tempat_wisata WHERE id_wisata = $id_wisata";
$query_wisata = mysqli_query($koneksi, $sql_wisata);
$data_wisata = mysqli_fetch_assoc($query_wisata);

if (!$data_wisata) {
    header('Location: tampil.php?pesan=data_tidak_ditemukan');
    exit;
}

// 3. Ambil Data Kategori (Untuk Dropdown)
$sql_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$query_kategori = mysqli_query($koneksi, $sql_kategori);

// 4. Set Judul Halaman
$page_title = 'Edit Tempat Wisata';

// 5. Panggil Header Template
include '../includes/header_admin.php';
?>

<h1 class="h3 mb-4 text-gray-800"><?php echo $page_title; ?></h1>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Data: <?php echo htmlspecialchars($data_wisata['nama_wisata']); ?></h6>
            </div>
            <div class="card-body">
                <form action="proses.php?aksi=edit" method="POST" enctype="multipart/form-data">
                    
                    <input type="hidden" name="id_wisata" value="<?php echo $data_wisata['id_wisata']; ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="nama_wisata">Nama Tempat Wisata</label>
                                <input type="text" class="form-control" id="nama_wisata" name="nama_wisata" 
                                       value="<?php echo htmlspecialchars($data_wisata['nama_wisata']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="id_kategori">Kategori Wisata</label>
                                <select class="form-control" id="id_kategori" name="id_kategori" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    if ($query_kategori && mysqli_num_rows($query_kategori) > 0) {
                                        while ($data_kategori = mysqli_fetch_assoc($query_kategori)) {
                                            // Logika 'selected' agar dropdown memilih kategori yang lama
                                            $selected = ($data_kategori['id_kategori'] == $data_wisata['id_kategori']) ? 'selected' : '';
                                            echo '<option value="' . $data_kategori['id_kategori'] . '" ' . $selected . '>' 
                                                 . htmlspecialchars($data_kategori['nama_kategori']) 
                                                 . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="alamat">Alamat Lengkap</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2"><?php echo htmlspecialchars($data_wisata['alamat']); ?></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="5"><?php echo htmlspecialchars($data_wisata['deskripsi_lengkap']); ?></textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label for="foto_utama">Ganti Foto Utama (Opsional)</label>
                        <input type="file" class="form-control-file" id="foto_utama" name="foto_utama" accept="image/*">
                        
                        <?php if (!empty($data_wisata['foto_utama'])) { ?>
                            <div class="mt-3">
                                <p class="mb-1 text-muted small">Foto Saat Ini:</p>
                                <img src="../../assets/uploads/<?php echo htmlspecialchars($data_wisata['foto_utama']); ?>" 
                                     width="150" class="img-thumbnail">
                            </div>
                        <?php } ?>
                    </div>

                    <div class="text-right">
                        <a href="tampil.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
include '../includes/footer_admin.php';
?>
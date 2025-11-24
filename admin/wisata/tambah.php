<?php
// 1. Sertakan file koneksi & cek login
include '../cek_login.php';
include '../koneksi.php';

// 2. Ambil Data Kategori (Untuk Dropdown)
$sql_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$query_kategori = mysqli_query($koneksi, $sql_kategori);

// 3. Set Judul Halaman
$page_title = 'Tambah Wisata Baru';

// 4. Panggil Header Template
include '../includes/header_admin.php';
?>

<h1 class="h3 mb-4 text-gray-800"><?php echo $page_title; ?></h1>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Tambah Wisata</h6>
            </div>
            <div class="card-body">
                <form action="proses.php?aksi=tambah" method="POST" enctype="multipart/form-data">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="nama_wisata">Nama Tempat Wisata</label>
                                <input type="text" class="form-control" id="nama_wisata" name="nama_wisata" required>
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
                                            echo '<option value="' . $data_kategori['id_kategori'] . '">' 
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
                        <textarea class="form-control" id="alamat" name="alamat" rows="2"></textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="deskripsi_lengkap">Deskripsi Lengkap</label>
                        <textarea class="form-control" id="deskripsi_lengkap" name="deskripsi_lengkap" rows="5"></textarea>
                    </div>

                    <div class="form-group mb-4">
                        <label for="foto_utama">Foto Utama</label>
                        <input type="file" class="form-control-file" id="foto_utama" name="foto_utama" accept="image/*">
                        <small class="form-text text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                    </div>

                    <div class="text-right">
                        <a href="tampil.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan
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
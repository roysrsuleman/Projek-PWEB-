<?php
// 1. Sertakan file koneksi & cek login
include '../cek_login.php';
include '../koneksi.php';

// 2. Logika PHP (Ambil data berdasarkan ID)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: tampil.php?pesan=id_tidak_valid');
    exit;
}
$id_kategori = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql = "SELECT * FROM kategori WHERE id_kategori = $id_kategori";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

// Cek jika data tidak ditemukan
if (!$data) {
    header('Location: tampil.php?pesan=data_tidak_ditemukan');
    exit;
}

// 3. Set Judul Halaman (untuk <title> di header)
$page_title = 'Edit Kategori';

// 4. Panggil Header (Template SB Admin)
include '../includes/header_admin.php';
?>

<h1 class="h3 mb-4 text-gray-800">Edit Kategori: <?php echo htmlspecialchars($data['nama_kategori']); ?></h1>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Data</h6>
            </div>
            <div class="card-body">
                <form action="proses.php?aksi=edit" method="POST">

                    <input type="hidden" name="id_kategori" value="<?php echo $data['id_kategori']; ?>">

                    <div class="form-group mb-3">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" 
                               value="<?php echo htmlspecialchars($data['nama_kategori']); ?>" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="deskripsi_kategori">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi_kategori" name="deskripsi_kategori" 
                                  rows="4"><?php echo htmlspecialchars($data['deskripsi_kategori']); ?></textarea>
                    </div>

                    <div class="text-right"> <a href="tampil.php" class="btn btn-secondary">
                            Batal
                        </a>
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
// 5. Panggil Footer (Template SB Admin)
include '../includes/footer_admin.php';
?>
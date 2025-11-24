<?php
// 1. Sertakan file koneksi & cek login
include '../cek_login.php';
include '../koneksi.php';

// 2. Validasi ID Wisata
if (!isset($_GET['id_wisata']) || empty($_GET['id_wisata'])) {
    header('Location: ../wisata/tampil.php?pesan=id_tidak_valid');
    exit;
}
$id_wisata = mysqli_real_escape_string($koneksi, $_GET['id_wisata']);

// Ambil info wisata (untuk judul)
$sql_wisata = "SELECT nama_wisata FROM tempat_wisata WHERE id_wisata = $id_wisata";
$query_wisata = mysqli_query($koneksi, $sql_wisata);
$data_wisata = mysqli_fetch_assoc($query_wisata);

if (!$data_wisata) {
    header('Location: ../wisata/tampil.php?pesan=data_tidak_ditemukan');
    exit;
}

// Ambil semua foto galeri
$sql_galeri = "SELECT * FROM galeri_foto WHERE id_wisata = $id_wisata ORDER BY id_foto DESC";
$query_galeri = mysqli_query($koneksi, $sql_galeri);

// 3. Set Judul
$page_title = 'Galeri Foto: ' . htmlspecialchars($data_wisata['nama_wisata']);

// 4. Panggil Header
include '../includes/header_admin.php';
?>

<h1 class="h3 mb-4 text-gray-800"><?php echo $page_title; ?></h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Upload Foto Baru</h6>
    </div>
    <div class="card-body">
        <form action="proses.php?aksi=tambah" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_wisata" value="<?php echo $id_wisata; ?>">
            
            <div class="form-group">
                <label>Pilih Foto (Bisa pilih banyak sekaligus)</label>
                <input type="file" class="form-control-file" name="foto[]" accept="image/*" multiple required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-upload mr-1"></i> Upload
            </button>
            <a href="../wisata/tampil.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Foto di Galeri</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <?php
            if ($query_galeri && mysqli_num_rows($query_galeri) > 0) {
                while ($data_foto = mysqli_fetch_assoc($query_galeri)) {
            ?>
                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                        <div class="card h-100 border-bottom-danger">
                            <img src="../../assets/uploads/<?php echo htmlspecialchars($data_foto['nama_file_foto']); ?>" 
                                 class="card-img-top" style="height: 150px; object-fit: cover;">
                            
                            <div class="card-body text-center p-2">
                                <a href="proses.php?aksi=hapus&id_foto=<?php echo $data_foto['id_foto']; ?>&id_wisata=<?php echo $id_wisata; ?>" 
                                   class="btn btn-danger btn-sm btn-block"
                                   onclick="return confirm('Hapus foto ini?');">
                                    <i class="fas fa-trash mr-1"></i> Hapus
                                </a>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<div class="col-12"><div class="alert alert-light">Belum ada foto. Silakan upload.</div></div>';
            }
            ?>
        </div>
    </div>
</div>
<?php
include '../includes/footer_admin.php';
?>
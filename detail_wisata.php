<?php
// 1. KONEKSI DATABASE
include 'admin/koneksi.php';

// 2. CEK APAKAH ADA ID DI URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id_wisata = mysqli_real_escape_string($koneksi, $_GET['id']);

// --- (A) AMBIL DATA TEMPAT WISATA ---
$sql_wisata = "SELECT tw.*, k.nama_kategori 
               FROM tempat_wisata AS tw
               JOIN kategori AS k ON tw.id_kategori = k.id_kategori
               WHERE tw.id_wisata = $id_wisata";
$query_wisata = mysqli_query($koneksi, $sql_wisata);

if (mysqli_num_rows($query_wisata) == 0) {
    header('Location: index.php?pesan=data_tidak_ditemukan');
    exit;
}
$data_wisata = mysqli_fetch_assoc($query_wisata);

// --- (B) AMBIL DATA Ulasan ---
$sql_ulasan = "SELECT * FROM ulasan WHERE id_wisata = $id_wisata ORDER BY tanggal_ulasan DESC";
$query_ulasan = mysqli_query($koneksi, $sql_ulasan);

// 3. INCLUDE HEADER
include 'includes/header.php';
?>

    <div class="container mt-5">
        <div class="row">
            
            <div class="col-lg-8">
                <img src="assets/uploads/<?php echo htmlspecialchars($data_wisata['foto_utama']); ?>" 
                     class="img-fluid rounded shadow-sm w-100 mb-3" 
                     alt="<?php echo htmlspecialchars($data_wisata['nama_wisata']); ?>">
                
                <h1 class="fw-bold mb-0"><?php echo htmlspecialchars($data_wisata['nama_wisata']); ?></h1>
                <span class="badge bg-primary fs-6 mb-3">
                    <i class="bi bi-tag-fill"></i> <?php echo htmlspecialchars($data_wisata['nama_kategori']); ?>
                </span>
                <p class="text-muted fs-5">
                    <i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($data_wisata['alamat']); ?>
                </p>
                <hr>
                <h4 class="fw-bold">Deskripsi</h4>
                <div class="fs-5">
                    <?php echo nl2br(htmlspecialchars($data_wisata['deskripsi_lengkap'])); ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 80px;">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-chat-square-dots-fill me-2"></i>Beri Ulasan Anda</h4>
                    </div>
                    <div class="card-body">
                        <form action="proses_ulasan.php" method="POST">
                            <input type="hidden" name="id_wisata" value="<?php echo $data_wisata['id_wisata']; ?>">
                            
                            <div class="mb-3">
                                <label for="nama_pengunjung" class="form-label fw-bold">Nama Anda</label>
                                <input type="text" class="form-control" id="nama_pengunjung" name="nama_pengunjung" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="rating" class="form-label fw-bold">Rating</label>
                                <select class="form-select" id="rating" name="rating" required>
                                    <option value="">-- Beri Bintang --</option>
                                    <option value="5">⭐⭐⭐⭐⭐ (Sangat Bagus)</option>
                                    <option value="4">⭐⭐⭐⭐ (Bagus)</option>
                                    <option value="3">⭐⭐⭐ (Cukup)</option>
                                    <option value="2">⭐⭐ (Kurang)</option>
                                    <option value="1">⭐ (Buruk)</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="isi_ulasan" class="form-label fw-bold">Isi Ulasan</label>
                                <textarea class="form-control" id="isi_ulasan" name="isi_ulasan" rows="4" required></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Kirim Ulasan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-5">

        <div class="row">
            <div class="col-12">
                <h2 class="fw-bold mb-4">Ulasan Pengunjung</h2>
                <?php
                if ($query_ulasan && mysqli_num_rows($query_ulasan) > 0) {
                    while ($data_ulasan = mysqli_fetch_assoc($query_ulasan)) {
                ?>
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title fw-bold mb-0"><?php echo htmlspecialchars($data_ulasan['nama_pengunjung']); ?></h5>
                                <p class="card-text text-muted mb-2">
                                    <?php echo str_repeat('⭐', $data_ulasan['rating']); ?>
                                    <small class="ms-2"><?php echo date('d M Y', strtotime($data_ulasan['tanggal_ulasan'])); ?></small>
                                </p>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($data_ulasan['isi_ulasan'])); ?></p>
                            </div>
                        </div>
                <?php
                    } // Akhir loop
                } else {
                    echo '<div class="alert alert-secondary text-center">Belum ada ulasan untuk tempat ini. Jadilah yang pertama!</div>';
                }
                ?>
            </div>
        </div>
    </div>

<?php
// 4. INCLUDE FOOTER
include 'includes/footer.php';
?>
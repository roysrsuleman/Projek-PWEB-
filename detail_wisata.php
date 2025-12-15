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

<!-- Breadcrumb / Back Button -->
<div class="container mt-5">
    <a href="daftar_wisata.php" class="text-decoration-none text-muted mb-4 d-inline-block hover-arrow">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Wisata
    </a>
</div>

<div class="container">
    <div class="row gx-lg-5">

        <!-- Left Column: Content -->
        <div class="col-lg-8 mb-5 mb-lg-0">
            <!-- Image Wrapper with Shadow -->
            <div class="position-relative mb-4">
                <img src="assets/uploads/<?php echo htmlspecialchars($data_wisata['foto_utama']); ?>"
                    class="img-fluid rounded-4 shadow w-100" style="object-fit: cover; height: 400px;"
                    alt="<?php echo htmlspecialchars($data_wisata['nama_wisata']); ?>">
                <span
                    class="badge bg-white text-success position-absolute bottom-0 start-0 m-4 px-3 py-2 rounded-pill shadow-sm fs-6 fw-bold">
                    <i class="bi bi-tag-fill me-1"></i> <?php echo htmlspecialchars($data_wisata['nama_kategori']); ?>
                </span>
            </div>

            <h1 class="display-5 fw-bold text-dark mb-2"><?php echo htmlspecialchars($data_wisata['nama_wisata']); ?>
            </h1>

            <div class="d-flex align-items-center text-muted mb-4 fs-6">
                <i class="bi bi-geo-alt-fill text-warning me-2"></i>
                <span><?php echo htmlspecialchars($data_wisata['alamat']); ?></span>
            </div>

            <div class="bg-light p-4 rounded-4 mb-5 border-start border-4 border-success">
                <h4 class="fw-bold text-success mb-3">Tentang Destinasi</h4>
                <div class="fs-6 lh-lg text-secondary">
                    <?php echo nl2br(htmlspecialchars($data_wisata['deskripsi_lengkap'])); ?>
                </div>
            </div>

            <!-- Reviews List Section -->
            <div>
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3 class="fw-bold mb-0">Ulasan Pengunjung</h3>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                        <?php echo mysqli_num_rows($query_ulasan); ?> Ulasan
                    </span>
                </div>

                <?php
                if ($query_ulasan && mysqli_num_rows($query_ulasan) > 0) {
                    while ($data_ulasan = mysqli_fetch_assoc($query_ulasan)) {
                        ?>
                        <div class="card border-0 shadow-sm mb-3 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width: 45px; height: 45px; font-weight: bold;">
                                            <?php echo strtoupper(substr($data_ulasan['nama_pengunjung'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">
                                                <?php echo htmlspecialchars($data_ulasan['nama_pengunjung']); ?>
                                            </h6>
                                            <small class="text-muted" style="font-size: 0.8rem;">
                                                <?php echo date('d M Y', strtotime($data_ulasan['tanggal_ulasan'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="text-warning small">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $data_ulasan['rating']) {
                                                echo '<i class="bi bi-star-fill"></i>';
                                            } else {
                                                echo '<i class="bi bi-star text-muted opacity-25"></i>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                                <p class="card-text text-secondary mt-2 ps-lg-5 ms-lg-2 bg-light p-3 rounded-3"
                                    style="font-style: italic;">
                                    "<?php echo nl2br(htmlspecialchars($data_ulasan['isi_ulasan'])); ?>"
                                </p>
                            </div>
                        </div>
                        <?php
                    } // Akhir loop
                } else {
                    echo '
                        <div class="text-center py-5 bg-light rounded-4">
                            <i class="bi bi-chat-square-text text-muted fs-1 opacity-50"></i>
                            <p class="text-muted mt-3 mb-0">Belum ada ulasan. Jadilah yang pertama memberikan ulasan!</p>
                        </div>
                        ';
                }
                ?>
            </div>
        </div>

        <!-- Right Column: Review Form -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px;"> <!-- Clean sticky sidebar -->
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="card-header bg-success text-white p-4 border-0 text-center">
                        <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Bagikan Pengalaman</h5>
                        <p class="small text-white-50 mb-0 mt-1">Ceritakan pengalaman liburan Anda disini</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true): ?>
                            <form action="proses_ulasan.php" method="POST">
                                <input type="hidden" name="id_wisata" value="<?php echo $id_wisata; ?>">

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-uppercase text-secondary">Nama
                                        Pengguna</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i
                                                class="bi bi-person-fill text-muted"></i></span>
                                        <input type="text" class="form-control bg-light border-0"
                                            value="<?php echo isset($_SESSION['nama_pengguna']) ? $_SESSION['nama_pengguna'] : 'User'; ?>"
                                            readonly>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-uppercase text-secondary">Rating</label>
                                    <select name="rating" class="form-select border-success text-success fw-bold" required>
                                        <option value="5">⭐⭐⭐⭐⭐ (Sangat Bagus)</option>
                                        <option value="4">⭐⭐⭐⭐ (Bagus)</option>
                                        <option value="3">⭐⭐⭐ (Cukup)</option>
                                        <option value="2">⭐⭐ (Kurang)</option>
                                        <option value="1">⭐ (Buruk)</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-uppercase text-secondary">Ulasan
                                        Anda</label>
                                    <textarea name="komentar" class="form-control bg-light border-0" rows="4"
                                        placeholder="Ketik ulasan Anda disini..." required></textarea>
                                </div>

                                <button type="submit" class="btn btn-tour-primary w-100 py-2 rounded-pill fw-bold shadow-sm"
                                    style="background-color: var(--color-primary); color: white;">
                                    <i class="bi bi-send-fill me-2"></i> Kirim Ulasan
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <div class="mb-3">
                                    <span
                                        class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle"
                                        style="width: 60px; height: 60px;">
                                        <i class="bi bi-lock-fill text-secondary fs-4"></i>
                                    </span>
                                </div>
                                <h6 class="fw-bold mb-2">Login Diperlukan</h6>
                                <p class="text-muted small mb-4">Anda harus masuk ke akun Anda untuk dapat menulis ulasan.
                                </p>
                                <div class="d-grid gap-2">
                                    <a href="login.php" class="btn btn-outline-success rounded-pill">Masuk</a>
                                    <a href="register.php" class="btn btn-success rounded-pill text-white">Daftar</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Optional: Mini Map or Contact could go here -->
            </div>
        </div>
    </div>
</div>

<?php
// 4. INCLUDE FOOTER
include 'includes/footer.php';
?>
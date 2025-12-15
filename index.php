<?php
session_start();
// 1. KONEKSI DATABASE
include 'admin/koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] != true) {
    header("location:login.php?pesan=belum_login");
    exit;
}

// CEK ROLE (Jika Admin coba akses halaman user ini, lempar ke dashboard admin)
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header("location:admin/index.php");
    exit;
}

// 2. INCLUDE HEADER
include 'includes/header.php';

// 3. Ambil data wisata (3 data terbaru)
$sql_wisata = "SELECT * FROM tempat_wisata 
               WHERE foto_utama != ''
               ORDER BY id_wisata DESC 
               LIMIT 3";
$query_wisata = mysqli_query($koneksi, $sql_wisata);
?>

<!-- HERO SECTION -->
<div class="container mt-4">
    <div class="hero-wrapper text-center">
        <!-- Badge -->
        <span class="badge rounded-pill bg-light text-success shadow-sm mb-3 px-3 py-2 fw-bold text-uppercase ls-1">
            ✨ Wonderful Gorontalo
        </span>

        <!-- Main Heading -->
        <h1 class="hero-title fw-bold">
            Temukan Surga Tersembunyi<br>
            <span style="color: var(--color-secondary);">Di Sekitar Anda</span>
        </h1>

        <!-- Subheading -->
        <p class="hero-text text-muted mx-auto" style="max-width: 600px;">
            Nikmati keindahan alam nusantara dengan pengalaman perjalanan tak terlupakan.
            Kami menyediakan panduan destinasi terbaik untuk liburan Anda.
        </p>

        <!-- Buttons -->
        <div class="d-flex justify-content-center gap-3 mb-5">
            <a href="#explore" class="btn-tourism shadow-lg">Mulai Sekarang</a>
        </div>

        <!-- Hero Image -->
        <div class="position-relative">
            <img src="assets/uploads/hero_tropical_vibrant.png" alt="Hero" class="hero-img shadow-lg"
                style="border-radius: 25px;">
            <!-- Floating Card Decoration (Optional) -->
            <div class="d-none d-md-block bg-white p-3 rounded-4 shadow position-absolute"
                style="bottom: 30px; left: 30px; max-width: 200px; text-align: left;">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width: 30px; height: 30px;">
                        <i class="bi bi-check-lg small"></i>
                    </div>
                    <small class="fw-bold">Terverifikasi</small>
                </div>
                <p class="small text-muted mb-0 lh-sm">Destinasi aman dan terpercaya pilihan traveler.</p>
            </div>
        </div>
    </div>
</div>

<!-- SERVICES SECTION -->
<section class="py-5">
    <div class="container my-5">
        <div class="row align-items-center gy-5">
            <!-- Left Side: Text & Stats -->
            <div class="col-lg-6">
                <div class="pe-lg-5"> <!-- Added padding right for breathing room -->
                    <h2 class="fw-bold mb-4 display-5" style="color: var(--color-text-main);">
                        Kenapa Ribuan Traveler <br>
                        <span style="color: var(--color-primary);">Memilih Kami?</span>
                    </h2>
                    <p class="text-muted mb-5 lead">
                        Dari pegunungan asri hingga pantai eksotis, kami membuat penjelajahan nusantara lebih mudah,
                        aman, dan berkesan.
                    </p>

                    <!-- Stats -->
                    <div class="row g-4 mb-4">
                        <div class="col-auto text-center stat-item me-4">
                            <h3 class="display-6">12k+</h3>
                            <p class="mt-1">Happy<br>Travelers</p>
                        </div>
                        <div class="col-auto text-center stat-item me-4">
                            <h3 class="display-6">10th</h3>
                            <p class="mt-1">Pengalaman<br>Industri</p>
                        </div>
                        <div class="col-auto text-center stat-item">
                            <h3 class="display-6">50+</h3>
                            <p class="mt-1">Destinasi<br>Domestik</p>
                        </div>
                    </div>

                    <!-- Socials -->
                    <div class="d-flex gap-3 mt-4">
                        <a href="#"
                            class="btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;"><i class="bi bi-instagram"></i></a>
                        <a href="#"
                            class="btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;"><i class="bi bi-twitter"></i></a>
                        <a href="#"
                            class="btn btn-outline-success rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>
            </div>

            <!-- Right Side: Vertical Feature Cards -->
            <div class="col-lg-6"> <!-- Equal width -->
                <div class="d-flex flex-column gap-4">
                    <!-- Card 1 -->
                    <div class="feature-card">
                        <div class="feature-icon-box">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div>
                            <h5>Booking Mudah & Cepat</h5>
                            <p class="mb-0">Sistem reservasi online yang praktis dan efisien dalam hitungan menit.</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="feature-card" style="background: var(--color-secondary);"> <!-- Variant color -->
                        <div class="feature-icon-box" style="color: var(--color-secondary);">
                            <i class="bi bi-tag-fill"></i>
                        </div>
                        <div>
                            <h5>Harga Terbaik</h5>
                            <p class="mb-0">Jaminan harga kompetitif tanpa biaya tersembunyi untuk budget Anda.</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="feature-card">
                        <div class="feature-icon-box">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div>
                            <h5>Dukungan 24/7</h5>
                            <p class="mb-0">Tim support profesional kami siap membantu perjalanan Anda kapanpun.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- DESTINATIONS -->
<section class="py-5 bg-light" id="explore" style="border-radius: 50px 50px 0 0;">
    <div class="container mb-5 pt-4">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold m-0 mt-1">Top Destinations</h2>
            </div>
            <div class="text-muted d-none d-md-block" style="max-width: 400px; text-align: right; font-size: 0.9rem;">
                Mulai dari pesona pulau hingga kesejukan pegunungan, temukan tujuan perjalanan Anda berikutnya.
            </div>
        </div>

        <div class="row g-4">
            <?php
            // Update Limit to 4 to match design
            $sql_wisata = "SELECT * FROM tempat_wisata 
                           WHERE foto_utama != ''
                           ORDER BY id_wisata DESC 
                           LIMIT 4";
            $query_wisata = mysqli_query($koneksi, $sql_wisata);

            if ($query_wisata && mysqli_num_rows($query_wisata) > 0) {
                while ($data = mysqli_fetch_assoc($query_wisata)) {
                    ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="dest-card-modern h-100 position-relative overflow-hidden shadow-sm"
                            style="border-radius: 24px; cursor: pointer;">

                            <!-- Full Background Image -->
                            <img src="assets/uploads/<?php echo htmlspecialchars($data['foto_utama']); ?>"
                                alt="<?php echo htmlspecialchars($data['nama_wisata']); ?>"
                                class="w-100 h-100 position-absolute top-0 start-0"
                                style="object-fit: cover; transition: transform 0.5s ease;">

                            <!-- Gradient Overlay for Readability -->
                            <div class="position-absolute bottom-0 start-0 w-100 p-4"
                                style="background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%); z-index: 2;">

                                <h5 class="fw-bold text-white mb-1"><?php echo htmlspecialchars($data['nama_wisata']); ?></h5>

                                <div class="d-flex align-items-center text-white-50 small">
                                    <i class="bi bi-geo-alt-fill me-1 text-danger"></i>
                                    <span class="text-truncate" style="max-width: 150px;">
                                        <?php
                                        // Extract simple location (e.g., city/region)
                                        $parts = explode(',', $data['alamat']);
                                        $region = isset($parts[count($parts) - 2]) ? trim($parts[count($parts) - 2]) : 'Indoensia';
                                        echo $region;
                                        ?>
                                    </span>
                                    <span class="mx-2">|</span>
                                    <i class="bi bi-star-fill text-warning me-1"></i> 4.8
                                </div>
                            </div>

                            <!-- Clickable Link Overlay -->
                            <a href="detail_wisata.php?id=<?php echo $data['id_wisata']; ?>"
                                class="position-absolute top-0 start-0 w-100 h-100 z-3"></a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-12 text-center text-muted">Belum ada data destinasi.</div>';
            }
            ?>
        </div>

        <!-- View All Button (Centered below) -->
        <div class="text-center mt-5">
            <a href="daftar_wisata.php" class="btn btn-dark rounded-pill px-4 py-2 small">View more</a>
        </div>
    </div>
</section>

<!-- CALL TO ACTION (Improved) -->


<?php
// 4. INCLUDE FOOTER
include 'includes/footer.php';
?>
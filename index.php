<?php
// 1. KONEKSI DATABASE
include 'admin/koneksi.php';

// 2.  INCLUDE HEADER
include 'includes/header.php';

// 3. Ambil data wisata (misal: 6 data terbaru)
$sql_wisata = "SELECT * FROM tempat_wisata 
               WHERE foto_utama != ''
               ORDER BY id_wisata DESC 
               LIMIT 6";
$query_wisata = mysqli_query($koneksi, $sql_wisata);
?>

    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Selamat Datang di Sistem Informasi Pariwisata</h1>
            <p class="lead">Temukan destinasi wisata menarik di daerah kami.</p>
            
            <a href="daftar_wisata.php" class="btn btn-accent btn-lg mt-3">
                <i class="bi bi-search me-1"></i> Jelajahi Sekarang
            </a>
        </div>
    </div>

    <div class="container mt-5">
    <div class="row text-center">
        <div class="col-12">
            <h2 class="fw-bold">Jelajahi Berdasarkan Kategori</h2>
            <p class="text-muted">Temukan petualangan yang sesuai dengan minat Anda.</p>
        </div>
    </div>
    
    <div class="row g-4 mt-3">
        <?php
        // Ambil 3 Kategori Teratas dari DB
        $sql_kategori = "SELECT * FROM kategori LIMIT 3";
        $query_kategori = mysqli_query($koneksi, $sql_kategori);
        
        // Sediakan ikon default
        $icons = ['bi-tree-fill', 'bi-water', 'bi-building'];
        $i = 0;

        if ($query_kategori && mysqli_num_rows($query_kategori) > 0) {
            while ($kategori = mysqli_fetch_assoc($query_kategori)) {
        ?>
                <div class="col-md-4">
                    <div class="card h-100 text-center p-3">
                        <i class="bi <?php echo $icons[$i++]; ?> text-primary" style="font-size: 3rem;"></i>
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($kategori['nama_kategori']); ?></h5>
                            <p class="card-text small text-muted">
                                <?php echo htmlspecialchars(substr($kategori['deskripsi_kategori'], 0, 50)); ?>...
                            </p>
                            <a href="daftar_wisata.php?kategori=<?php echo $kategori['id_kategori']; ?>" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
        <?php
            }
        }
        ?>
    </div>
</div>

    </div>
    <div class="container mt-5">
        
        <div class="row text-center mb-4">
            <div class="col-12">
                <h2 class="fw-bold">Wisata Unggulan</h2>
                <p>Beberapa destinasi pilihan yang wajib Anda kunjungi.</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php
            // Cek jika ada data wisata
            if ($query_wisata && mysqli_num_rows($query_wisata) > 0) {
                
                while ($data = mysqli_fetch_assoc($query_wisata)) {
            ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="assets/uploads/<?php echo htmlspecialchars($data['foto_utama']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($data['nama_wisata']); ?>">
                            
                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($data['nama_wisata']); ?></h5>
                                <p class="card-text text-muted">
                                    <?php 
                                    // Potong deskripsi agar tidak terlalu panjang
                                    $deskripsi_singkat = substr(strip_tags($data['deskripsi_lengkap']), 0, 100);
                                    echo htmlspecialchars($deskripsi_singkat) . '...'; 
                                    ?>
                                </p>
                            </div>
                            <div class="card-footer bg-white border-top-0 pb-3">
                                <a href="detail_wisata.php?id=<?php echo $data['id_wisata']; ?>" 
                                   class="btn btn-outline-primary w-100">
                                    <i class="bi bi-eye-fill me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
            <?php
                } // Akhir loop
            } else {
                echo '<div class="col-12"><div class="alert alert-secondary text-center">Belum ada data tempat wisata.</div></div>';
            }
            ?>
        </div>
    </div>

<?php
// 4. INCLUDE FOOTER
include 'includes/footer.php';
?>
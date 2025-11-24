<?php
// 1. KONEKSI DATABASE
include 'admin/koneksi.php';

// --- (A) Ambil Data Kategori untuk Filter ---
$sql_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$query_kategori = mysqli_query($koneksi, $sql_kategori);

// --- (B) Siapkan Variabel Filter ---
// Ambil nilai filter dari URL (method GET)
$filter_kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : '';
$filter_search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';

// --- (C) Buat Query SQL Dinamis ---
$sql_wisata = "SELECT tw.*, k.nama_kategori 
               FROM tempat_wisata AS tw
               JOIN kategori AS k ON tw.id_kategori = k.id_kategori";

// Buat array untuk kondisi WHERE
$where_conditions = [];

// Jika ada filter kategori
if (!empty($filter_kategori)) {
    $where_conditions[] = "tw.id_kategori = '$filter_kategori'";
}

// Jika ada filter search
if (!empty($filter_search)) {
    // Cari di nama wisata ATAU deskripsi
    $where_conditions[] = "(tw.nama_wisata LIKE '%$filter_search%' OR tw.deskripsi_lengkap LIKE '%$filter_search%')";
}

// Gabungkan semua kondisi WHERE
if (count($where_conditions) > 0) {
    $sql_wisata .= " WHERE " . implode(' AND ', $where_conditions);
}

// Tambahkan Urutan
$sql_wisata .= " ORDER BY tw.nama_wisata ASC";

// Eksekusi query wisata
$query_wisata = mysqli_query($koneksi, $sql_wisata);


// 3. INCLUDE HEADER
$page_title = "Daftar Semua Wisata"; // Set judul halaman
include 'includes/header.php';
?>

    <div class="container-fluid bg-light py-4">
        <div class="container">
            <h2 class="h3 fw-bold mb-3">Temukan Destinasi Anda</h2>
            <form action="daftar_wisata.php" method="GET" class="row g-3 align-items-end">
                
                <div class="col-md-5">
                    <label for="kategori" class="form-label">Filter Berdasarkan Kategori:</label>
                    <select class="form-select" id="kategori" name="kategori">
                        <option value="">-- Semua Kategori --</option>
                        <?php
                        if ($query_kategori && mysqli_num_rows($query_kategori) > 0) {
                            mysqli_data_seek($query_kategori, 0); // Reset pointer
                            while ($data_kat = mysqli_fetch_assoc($query_kategori)) {
                                // Cek apakah kategori ini sedang dipilih
                                $selected = ($filter_kategori == $data_kat['id_kategori']) ? 'selected' : '';
                                echo '<option value="' . $data_kat['id_kategori'] . '" ' . $selected . '>' 
                                     . htmlspecialchars($data_kat['nama_kategori']) 
                                     . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <div class="col-md-5">
                    <label for="search" class="form-label">Cari Berdasarkan Nama / Deskripsi:</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           placeholder="Contoh: Pantai..." 
                           value="<?php echo htmlspecialchars($filter_search); ?>">
                </div>
                
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Terapkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="container mt-5">
        
        <div class="row g-4">
            <?php
            // Cek jika ada data wisata
            if ($query_wisata && mysqli_num_rows($query_wisata) > 0) {
                
                // 4. Loop data wisata
                while ($data = mysqli_fetch_assoc($query_wisata)) {
            ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <?php 
                            $foto_path = 'assets/uploads/' . htmlspecialchars($data['foto_utama']);
                            if (empty($data['foto_utama']) || !file_exists($foto_path)) {
                                // Jika foto tidak ada, gunakan placeholder
                                $foto_path = 'https://via.placeholder.com/400x200.png?text=Foto+Tidak+Tersedia';
                            }
                            ?>
                            
                            <img src="<?php echo $foto_path; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($data['nama_wisata']); ?>">
                            
                            <div class="card-body">
                                <span class="badge bg-primary mb-2">
                                    <?php echo htmlspecialchars($data['nama_kategori']); ?>
                                </span>
                                
                                <h5 class="card-title fw-bold">
                                    <?php echo htmlspecialchars($data['nama_wisata']); ?>
                                </h5>
                                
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
                } // Akhir loop while
            } else {
                // Jika tidak ada data ditemukan
                echo '
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        <h4 class="alert-heading">Data Tidak Ditemukan</h4>
                        <p>Maaf, tidak ada data wisata yang cocok dengan kriteria filter atau pencarian Anda. Silakan coba lagi.</p>
                    </div>
                </div>
                ';
            }
            ?>
        </div> </div> <?php
// 4. INCLUDE FOOTER
include 'includes/footer.php';
?>
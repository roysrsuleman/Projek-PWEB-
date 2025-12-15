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

// Jika ada filter search (client-side handling, but keep variable for input value)
// The SQL search condition is removed to allow client-side filtering on the full dataset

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

<!-- Header & Filter Section -->
<div class="container-fluid bg-light py-4">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold mb-2 text-dark">Temukan <span class="text-success">Destinasi</span></h2>
                <p class="text-muted lead mb-0 fs-6">Jelajahi surga tersembunyi di nusantara.</p>
            </div>
        </div>

        <!-- Modern Filter Bar -->
        <div class="bg-white p-3 rounded-4 shadow-sm border">
            <form action="daftar_wisata.php" method="GET" class="row g-3" id="filterForm">

                <div class="col-lg-6">
                    <label for="kategori" class="form-label small fw-bold text-uppercase text-muted ls-1"
                        style="font-size: 0.75rem;">Kategori Wisata</label>
                    <select class="form-select border-0 bg-light" id="kategori" name="kategori"
                        onchange="document.getElementById('filterForm').submit()">
                        <option value="">Semua Kategori</option>
                        <?php
                        if ($query_kategori && mysqli_num_rows($query_kategori) > 0) {
                            mysqli_data_seek($query_kategori, 0);
                            while ($data_kat = mysqli_fetch_assoc($query_kategori)) {
                                $selected = ($filter_kategori == $data_kat['id_kategori']) ? 'selected' : '';
                                echo '<option value="' . $data_kat['id_kategori'] . '" ' . $selected . '>'
                                    . htmlspecialchars($data_kat['nama_kategori'])
                                    . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="col-lg-6">
                    <label for="search" class="form-label small fw-bold text-uppercase text-muted ls-1"
                        style="font-size: 0.75rem;">Cari Nama Destinasi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 ps-3"><i
                                class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-0 bg-light" id="search" name="search"
                            placeholder="Cari nama tempat, lokasi..."
                            value="<?php echo htmlspecialchars($filter_search); ?>">
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('search');
         
        // Fungsi untuk melakukan filter
        function performFilter() {
            const filterValue = searchInput.value.toLowerCase();
            const items = document.querySelectorAll('.dest-item');           let visibleCount = 0;
            
            items.forEach(item => {
                const title = item.querySelector('.dest-title').textContent.toLowerCase();
                if (title.includes(filterValue)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Tampilkan pesan jika tidak ada hasil
            const noDataMsg = document.getElementById('no-data-message');
            if(visibleCount === 0 && items.length > 0) {
                if(!noDataMsg) {
                    const msgDiv = document.createElement('div');
                    msgDiv.id = 'no-data-message';
                    msgDiv.className = 'col-12 text-center py-5';
                    msgDiv.innerHTML = '<div class="alert alert-warning">Tidak ditemukan destinasi dengan nama tersebut.</div>';
                    document.getElementById('destinations-row').appendChild(msgDiv);
                } else {
                    noDataMsg.style.display = 'block';
                }
            } else if (noDataMsg) {
                noDataMsg.style.display = 'none';
            }
        }

        // Event Listener untuk input (Instant)
        searchInput.addEventListener('input', performFilter);
        
        // Jalankan filter saat halaman dimuat (jika ada value dari URL/repopulate)
        if (searchInput.value) {
            performFilter();
        }
    });
</script>

<!-- Destinations Grid -->
<div class="container py-5">

    <div class="row g-4" id="destinations-row">
        <?php
        // Cek jika ada data wisata
        if ($query_wisata && mysqli_num_rows($query_wisata) > 0) {

            // 4. Loop data wisata
            while ($data = mysqli_fetch_assoc($query_wisata)) {
                $foto_path = 'assets/uploads/' . htmlspecialchars($data['foto_utama']);
                if (empty($data['foto_utama']) || !file_exists($foto_path)) {
                    $foto_path = 'https://via.placeholder.com/400x300.png?text=No+Image';
                }
                ?>
                <div class="col-md-6 col-lg-4 dest-item">
                    <div class="dest-card h-100 d-flex flex-column">
                        <div class="card-img-wrap">
                            <span
                                class="badge bg-white text-success position-absolute top-0 start-0 m-3 shadow-sm px-3 py-2 rounded-pill fw-bold"
                                style="z-index: 2;">
                                <?php echo htmlspecialchars($data['nama_kategori']); ?>
                            </span>
                            <img src="<?php echo $foto_path; ?>" alt="<?php echo htmlspecialchars($data['nama_wisata']); ?>">
                        </div>

                        <div class="p-4 flex-grow-1 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold mb-0 text-dark dest-title">
                                    <?php echo htmlspecialchars($data['nama_wisata']); ?></h5>
                                <div class="text-warning small">
                                    <i class="bi bi-star-fill"></i> 4.8
                                </div>
                            </div>

                            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
                                <?php
                                $deskripsi_singkat = substr(strip_tags($data['deskripsi_lengkap']), 0, 90);
                                echo htmlspecialchars($deskripsi_singkat) . '...';
                                ?>
                            </p>

                            <a href="detail_wisata.php?id=<?php echo $data['id_wisata']; ?>"
                                class="btn btn-outline-success w-100 rounded-pill fw-bold">
                                Lihat Detail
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
    </div>
</div>
<?php
// 4. INCLUDE FOOTER
include 'includes/footer.php';
?>
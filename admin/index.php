<?php
// 1. Sertakan file koneksi & cek login
include 'cek_login.php';
include 'koneksi.php';

// 2. Set Judul Halaman
$page_title = 'Dashboard Admin';

// 3. Panggil Header (Template SB Admin)
include 'includes/header_admin.php';

// --- (A) LOGIKA KARTU STATISTIK ---
$q_wisata = mysqli_query($koneksi, "SELECT COUNT(id_wisata) AS total FROM tempat_wisata");
$total_wisata = mysqli_fetch_assoc($q_wisata)['total'];

$q_kategori = mysqli_query($koneksi, "SELECT COUNT(id_kategori) AS total FROM kategori");
$total_kategori = mysqli_fetch_assoc($q_kategori)['total'];

$q_ulasan = mysqli_query($koneksi, "SELECT COUNT(id_ulasan) AS total FROM ulasan");
$total_ulasan = mysqli_fetch_assoc($q_ulasan)['total'];

$q_admin = mysqli_query($koneksi, "SELECT COUNT(id_admin) AS total FROM admin");
$total_admin = mysqli_fetch_assoc($q_admin)['total'];


// --- (B) LOGIKA GRAFIK DONAT (KATEGORI) ---
$q_chart = mysqli_query($koneksi, "SELECT k.nama_kategori, COUNT(tw.id_wisata) AS total 
                                  FROM kategori AS k 
                                  LEFT JOIN tempat_wisata AS tw ON k.id_kategori = tw.id_kategori 
                                  GROUP BY k.nama_kategori 
                                  ORDER BY total DESC");
$chart_labels = [];
$chart_data = [];
// Palet warna bawaan SB Admin 2
$chart_colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69']; 
$color_index = 0;

while ($row = mysqli_fetch_assoc($q_chart)) {
    $chart_labels[] = $row['nama_kategori'];
    $chart_data[] = $row['total'];
    // Ambil warna dari palet, ulangi jika perlu
    $chart_bg_colors[] = $chart_colors[$color_index % count($chart_colors)];
    $color_index++;
}


// --- (C) LOGIKA FEED ULASAN TERBARU ---
$q_feed = mysqli_query($koneksi, "SELECT u.*, tw.nama_wisata 
                                FROM ulasan AS u 
                                JOIN tempat_wisata AS tw ON u.id_wisata = tw.id_wisata 
                                ORDER BY u.tanggal_ulasan DESC 
                                LIMIT 3");

?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?php echo $page_title; ?></h1>
</div>

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Tempat Wisata</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_wisata; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-map-marked-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Kategori</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_kategori; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Ulasan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_ulasan; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Admin</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_admin; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-xl-7 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Persebaran Wisata per Kategori</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="myPieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aktivitas Ulasan Terbaru</h6>
            </div>
            <div class="card-body">
                <?php
                if ($q_feed && mysqli_num_rows($q_feed) > 0) {
                    while ($data_feed = mysqli_fetch_assoc($q_feed)) {
                ?>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="d-flex justify-content-between">
                                <h6 class="font-weight-bold mb-0 text-dark">
                                    <i class="fas fa-user fa-sm text-gray-500 mr-1"></i>
                                    <?php echo htmlspecialchars($data_feed['nama_pengunjung']); ?>
                                </h6>
                                <span class="text-warning small">
                                    <?php echo str_repeat('⭐', $data_feed['rating']); ?>
                                </span>
                            </div>
                            <small class="text-muted">
                                mengomentari 
                                <strong class="text-primary"><?php echo htmlspecialchars($data_feed['nama_wisata']); ?></strong>
                            </small>
                            <p class="mb-0 mt-1 fst-italic">
                                "<?php echo htmlspecialchars(substr($data_feed['isi_ulasan'], 0, 70)); ?>..."
                            </p>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="alert alert-secondary">Belum ada ulasan yang masuk.</div>';
                }
                ?>
                
                <div class="text-center mt-3">
                    <a href="ulasan/tampil.php" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-search-plus mr-1"></i> Lihat Semua Ulasan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Selamat Datang & Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['admin_nama']); ?></strong>!</p>
                <p class="mb-4">Gunakan tombol di bawah untuk tugas yang paling sering Anda lakukan.</p>
                
                <a href="wisata/tambah.php" class="btn btn-primary btn-icon-split mr-2">
                    <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
                    <span class="text">Tambah Wisata Baru</span>
                </a>
                <a href="../index.php" target="_blank" class="btn btn-info btn-icon-split">
                    <span class="icon text-white-50"><i class="fas fa-eye"></i></span>
                    <span class="text">Lihat Website Publik</span>
                </a>
            </div>
        </div>
    </div>
</div>
<?php
// 4. Panggil Footer
include 'includes/footer_admin.php';
?>

<script>
// Menunggu halaman (DOM) selesai dimuat
document.addEventListener("DOMContentLoaded", function() {
    
    // ------------------------------------
    // Grafik Donat (Pie Chart)
    // ------------------------------------
    var ctx = document.getElementById("myPieChart");
    var myPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            // Data label (Nama Kategori) dari PHP
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                // Data angka (Jumlah Wisata) dari PHP
                data: <?php echo json_encode($chart_data); ?>,
                // Warna background dari PHP
                backgroundColor: <?php echo json_encode($chart_bg_colors); ?>,
                hoverBackgroundColor: <?php echo json_encode($chart_bg_colors); ?>, // Bisa dibuat lebih gelap jika mau
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
            },
            legend: {
                display: true,
                position: 'bottom' // Menampilkan legenda di bawah
            },
            cutoutPercentage: 75, // Ukuran lubang tengah
        },
    });
});
</script>
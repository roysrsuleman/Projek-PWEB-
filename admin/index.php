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
// Palet warna Tourism (Green, Teal, Amber, Blue)
$chart_colors = ['#00357fff','#059669', '#0891b2', '#d97706', '#2563eb', '#4b5563', '#d0e848ff', ];
$color_index = 0;

while ($row = mysqli_fetch_assoc($q_chart)) {
    $chart_labels[] = $row['nama_kategori'];
    $chart_data[] = $row['total'];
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

    <!-- Card: Total Wisata (Green) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100 py-2" style="border-left: 5px solid #059669 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #059669;">
                            Total Tempat Wisata</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_wisata; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-map-marked-alt fa-2x" style="color: #d1fae5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card: Total Kategori (Teal) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100 py-2" style="border-left: 5px solid #0891b2 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #0891b2;">
                            Total Kategori</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_kategori; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x" style="color: #cffafe;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card: Total Ulasan (Amber) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100 py-2" style="border-left: 5px solid #d97706 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #d97706;">Total Ulasan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_ulasan; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-comments fa-2x" style="color: #fef3c7;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card: Total Admin (Gray) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow h-100 py-2" style="border-left: 5px solid #4b5563 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #4b5563;">
                            Total Admin</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_admin; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-shield fa-2x" style="color: #e5e7eb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-xl-7 col-lg-7">
        <div class="card shadow mb-4 border-0">
            <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-bottom">
                <h6 class="m-0 font-weight-bold" style="color: #059669;">Persebaran Wisata per Kategori</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="myPieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5 col-lg-5">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-white border-bottom">
                <h6 class="m-0 font-weight-bold" style="color: #059669;">Aktivitas Ulasan Terbaru</h6>
            </div>
            <div class="card-body">
                <?php
                if ($q_feed && mysqli_num_rows($q_feed) > 0) {
                    while ($data_feed = mysqli_fetch_assoc($q_feed)) {
                        ?>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="d-flex justify-content-between">
                                <h6 class="font-weight-bold mb-0 text-dark">
                                    <i class="fas fa-user fa-sm mr-1 text-gray-400"></i>
                                    <?php echo htmlspecialchars($data_feed['nama_pengunjung']); ?>
                                </h6>
                                <span style="color: #d97706; font-size: 0.8rem;">
                                    <?php echo str_repeat('⭐', $data_feed['rating']); ?>
                                </span>
                            </div>
                            <small class="text-muted">
                                mengomentari
                                <strong
                                    style="color: #0891b2;"><?php echo htmlspecialchars($data_feed['nama_wisata']); ?></strong>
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
                    <a href="ulasan/tampil.php" class="btn btn-sm text-white" style="background: #0891b2;">
                        <i class="fas fa-search-plus mr-1"></i> Lihat Semua Ulasan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4 border-0 rounded-lg overflow-hidden">
            <div class="card-header py-3 bg-white border-0 d-flex align-items-center">
                <i class="fas fa-bolt mr-2" style="color: #059669;"></i>
                <h6 class="m-0 font-weight-bold" style="color: #059669;">Aksi Cepat Admin</h6>
            </div>
            <div class="card-body" style="background: linear-gradient(to right, #ffffff, #f0fdf4);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="font-weight-bold text-gray-800 mb-2">Halo,
                            <?php echo htmlspecialchars($_SESSION['nama_pengguna']); ?>! 👋</h4>
                        <p class="text-secondary mb-4">Selamat datang kembali di panel admin. Kelola data wisata,
                            kategori, dan ulasan dengan mudah dari sini.</p>

                        <a href="wisata/tambah.php" class="btn text-white px-4 rounded-pill shadow-sm py-2"
                            style="background: #059669;">
                            <i class="fas fa-plus-circle mr-2"></i> Tambah Wisata Baru
                        </a>
                    </div>
                    <div class="col-md-4 text-center d-none d-md-block">
                        <i class="fas fa-map-marked-alt" style="font-size: 6rem; color: #d1fae5;"></i>
                    </div>
                </div>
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
    document.addEventListener("DOMContentLoaded", function () {

        // ------------------------------------
        // Grafik Donat (Pie Chart)
        // ------------------------------------
        var ctx = document.getElementById("myPieChart");
        var myPieChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($chart_data); ?>,
                    backgroundColor: <?php echo json_encode($chart_bg_colors); ?>,
                    hoverBackgroundColor: <?php echo json_encode($chart_bg_colors); ?>,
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
                    position: 'bottom'
                },
                cutoutPercentage: 75,
            },
        });
    });
</script>
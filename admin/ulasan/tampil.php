<?php
// 1. Sertakan file koneksi & cek login
include '../cek_login.php';
include '../koneksi.php';

// 2. Set Judul Halaman
$page_title = 'Kelola Ulasan Pengunjung';

// 3. Panggil Header
include '../includes/header_admin.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 fw-bold">Kelola Ulasan Pengunjung</h1>
</div>

<div class="card shadow mb-4 border-0 rounded-lg overflow-hidden">
    <div class="card-header py-3 bg-white d-flex align-items-center">
        <h6 class="m-0 font-weight-bold" style="color: #059669;">Daftar Ulasan Masuk</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="15%">Nama</th>
                        <th width="10%">Rating</th>
                        <th>Isi Ulasan</th>
                        <th width="20%">Wisata</th>
                        <th width="10%">Tanggal</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT u.*, tw.nama_wisata 
                            FROM ulasan AS u
                            JOIN tempat_wisata AS tw ON u.id_wisata = tw.id_wisata
                            ORDER BY u.tanggal_ulasan DESC";
                    $query = mysqli_query($koneksi, $sql);

                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($data['nama_pengunjung']); ?></strong></td>
                                <td class="text-warning">
                                    <?php echo str_repeat('<i class="fas fa-star"></i>', $data['rating']); ?>
                                </td>
                                <td><?php echo nl2br(htmlspecialchars($data['isi_ulasan'])); ?></td>
                                <td>
                                    <a href="../../detail_wisata.php?id=<?php echo $data['id_wisata']; ?>" target="_blank">
                                        <?php echo htmlspecialchars($data['nama_wisata']); ?>
                                        <i class="fas fa-external-link-alt fa-xs text-gray-400"></i>
                                    </a>
                                </td>
                                <td><small><?php echo date('d/m/Y', strtotime($data['tanggal_ulasan'])); ?></small></td>
                                <td>
                                    <a href="proses.php?aksi=hapus&id=<?php echo $data['id_ulasan']; ?>"
                                        class="btn btn-danger btn-circle btn-sm" title="Hapus Ulasan"
                                        onclick="return confirm('Yakin hapus ulasan ini?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Belum ada ulasan.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php
include '../includes/footer_admin.php';
?>

<script>
    // Panggil plugin DataTables
    $(document).ready(function () {
        $('#dataTable').DataTable(); // Pastikan ID tabel Anda adalah "dataTable"
    });
</script>
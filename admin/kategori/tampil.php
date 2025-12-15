<?php
// 1. Sertakan file koneksi & cek login
// (Jalur: ../ artinya "naik satu folder" dari 'kategori' ke 'admin')
include '../cek_login.php';
include '../koneksi.php';

// 2. Set Judul Halaman (untuk <title> di header)
$page_title = 'Kelola Kategori';

// 3. Panggil Header (Template SB Admin)
// (Jalur: ../)
include '../includes/header_admin.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800 fw-bold">Kelola Kategori</h1>
</div>

<div class="card shadow mb-4 border-0 rounded-lg overflow-hidden">

    <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center align-middle">
        <h6 class="m-0 font-weight-bold" style="color: #059669;">Data Kategori Wisata</h6>

        <a href="tambah.php" class="btn text-white btn-sm rounded-pill shadow-sm px-3" style="background: #059669;">
            <i class="fas fa-plus mr-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 25%;">Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // 4. Logika PHP (Ambil data dari database)
                    $sql = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
                    $query = mysqli_query($koneksi, $sql);
                    $nomor = 1;

                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td><?php echo $nomor++; ?></td>
                                <td><?php echo htmlspecialchars($data['nama_kategori']); ?></td>
                                <td><?php echo htmlspecialchars($data['deskripsi_kategori']); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $data['id_kategori']; ?>"
                                        class="btn btn-warning btn-circle btn-sm" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="proses.php?aksi=hapus&id=<?php echo $data['id_kategori']; ?>"
                                        class="btn btn-danger btn-circle btn-sm" title="Hapus"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        // Jika tidak ada data
                        echo '<tr><td colspan="4" class="text-center">Belum ada data.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// 5. Panggil Footer (Template SB Admin)
// (Jalur: ../)
include '../includes/footer_admin.php';
?>

<script>
    // Panggil plugin DataTables
    $(document).ready(function () {
        $('#dataTable').DataTable({
            "columnDefs": [
                { "searchable": false, "targets": [0, 2, 3] } // Disable search for #, Deskripsi, Aksi. Only index 1 (Nama) is searchable.
            ]
        });
    });
</script>
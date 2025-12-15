<?php
session_start(); // Start session to access user name

// 1. KONEKSI DATABASE
include 'admin/koneksi.php';

// 2. Cek apakah metode pengiriman adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 3. Ambil semua data dari form (dan amankan)
    $id_wisata = mysqli_real_escape_string($koneksi, $_POST['id_wisata']);

    // Ambil nama dari session untuk keamanan (agar tidak bisa dimanipulasi via inspect element)
    $nama = isset($_SESSION['nama_pengguna']) ? mysqli_real_escape_string($koneksi, $_SESSION['nama_pengguna']) : 'Pengunjung';

    $rating = mysqli_real_escape_string($koneksi, $_POST['rating']);

    // Sesuaikan dengan name="komentar" di form detail_wisata.php
    $isi_ulasan = mysqli_real_escape_string($koneksi, $_POST['komentar']);

    // 4. Validasi data
    if (empty($id_wisata) || empty($nama) || empty($rating) || empty($isi_ulasan)) {
        die("Error: Semua field wajib diisi (Pastikan Anda sudah login).");
    }

    // 5. Buat Query SQL untuk INSERT
    $sql = "INSERT INTO ulasan (id_wisata, nama_pengunjung, rating, isi_ulasan) 
            VALUES ($id_wisata, '$nama', $rating, '$isi_ulasan')";

    // 6. Eksekusi Query
    $query = mysqli_query($koneksi, $sql);

    // 7. Cek apakah query berhasil
    if ($query) {
        // Jika berhasil, kembalikan pengunjung ke halaman detail
        header("Location: detail_wisata.php?id=" . $id_wisata . "&pesan=ulasan_sukses");
        exit;
    } else {
        die("Error: Gagal menyimpan ulasan. " . mysqli_error($koneksi));
    }

} else {
    // Jika file ini diakses langsung tanpa POST, tendang ke index.php
    header('Location: index.php');
    exit;
}
?>
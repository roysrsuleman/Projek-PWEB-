<?php
/*
 * File proses.php (Modul Ulasan)
 * Hanya menangani D (Delete) untuk ulasan.
 */

// 1. CEK LOGIN (wajib)
include '../cek_login.php';

// 2. KONEKSI DATABASE (wajib)
include '../koneksi.php';

// 3. Cek apakah ada parameter 'aksi'
if (isset($_GET['aksi'])) {

    $aksi = $_GET['aksi'];

    // =========================================================================
    // AKSI: HAPUS (DELETE)
    // =========================================================================
    if ($aksi == 'hapus') {
        
        // Ambil ID dari URL (method GET)
        $id_ulasan = mysqli_real_escape_string($koneksi, $_GET['id']);

        // Buat query SQL untuk DELETE
        $sql = "DELETE FROM ulasan WHERE id_ulasan = $id_ulasan";

        // Eksekusi query
        $query = mysqli_query($koneksi, $sql);

        if ($query) {
            header('Location: tampil.php?pesan=hapus_sukses');
            exit;
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
    
// 4. Jika 'aksi' tidak ada atau tidak cocok
} else {
    header('Location: tampil.php');
    exit;
}
?>
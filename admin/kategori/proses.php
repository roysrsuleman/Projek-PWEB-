<?php
/*
 * File proses.php
 * File ini bertugas untuk menangani C (Create), U (Update), D (Delete)
 * untuk data kategori.
 */

// 1. CEK LOGIN (wajib)
include '../cek_login.php';

// 2. KONEKSI DATABASE (wajib)
include '../koneksi.php';

// 3. Cek apakah ada parameter 'aksi' yang dikirim
if (isset($_GET['aksi'])) {

    // 4. Ambil nilai aksi
    $aksi = $_GET['aksi'];

    // =========================================================================
    // AKSI: TAMBAH (CREATE)
    // =========================================================================
    if ($aksi == 'tambah') {
        
        // Ambil data dari form (method POST)
        $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
        $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_kategori']);

        // Buat query SQL untuk INSERT
        $sql = "INSERT INTO kategori (nama_kategori, deskripsi_kategori) 
                VALUES ('$nama_kategori', '$deskripsi')";

        // Eksekusi query
        $query = mysqli_query($koneksi, $sql);

        // Cek jika query berhasil
        if ($query) {
            // Jika berhasil, redirect kembali ke halaman tampil.php
            header('Location: tampil.php?pesan=tambah_sukses');
            exit;
        } else {
            // Jika gagal, redirect dengan pesan error (opsional)
            echo "Error: " . mysqli_error($koneksi);
        }
    
    // =========================================================================
    // AKSI: EDIT (UPDATE)
    // =========================================================================
    } elseif ($aksi == 'edit') {
        
        // Ambil data dari form (method POST)
        // Kita butuh ID untuk menentukan data mana yang di-update
        $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
        $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
        $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_kategori']);

        // Buat query SQL untuk UPDATE
        $sql = "UPDATE kategori 
                SET nama_kategori = '$nama_kategori', 
                    deskripsi_kategori = '$deskripsi' 
                WHERE id_kategori = $id_kategori";

        // Eksekusi query
        $query = mysqli_query($koneksi, $sql);

        // Cek jika query berhasil
        if ($query) {
            // Jika berhasil, redirect kembali ke halaman tampil.php
            header('Location: tampil.php?pesan=edit_sukses');
            exit;
        } else {
            // Jika gagal
            echo "Error: " . mysqli_error($koneksi);
        }

    // =========================================================================
    // AKSI: HAPUS (DELETE)
    // =========================================================================
    } elseif ($aksi == 'hapus') {
        
        // Ambil ID dari URL (method GET)
        $id_kategori = mysqli_real_escape_string($koneksi, $_GET['id']);

        // Buat query SQL untuk DELETE
        $sql = "DELETE FROM kategori WHERE id_kategori = $id_kategori";

        // Eksekusi query
        $query = mysqli_query($koneksi, $sql);

        // Cek jika query berhasil
        if ($query) {
            // Jika berhasil, redirect kembali ke halaman tampil.php
            header('Location: tampil.php?pesan=hapus_sukses');
            exit;
        } else {
            // Jika gagal
            echo "Error: " . mysqli_error($koneksi);
        }
    }
    
// 5. Jika tidak ada 'aksi' yang cocok
} else {
    // Redirect ke halaman tampil jika file ini diakses tanpa parameter
    header('Location: tampil.php');
    exit;
}
?>
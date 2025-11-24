<?php
/*
 * File proses.php (Modul Galeri)
 * Menangani C (Create/Upload) dan D (Delete) foto galeri.
 */

// 1. CEK LOGIN (wajib)
include '../cek_login.php';

// 2. KONEKSI DATABASE (wajib)
include '../koneksi.php';

// 3. Tentukan PATH FOLDER UPLOAD
// Dari: admin/galeri/ -> ke admin/ -> ke pariwisata/ -> lalu assets/uploads/
$target_dir = "../../assets/uploads/";

// 4. Cek 'aksi'
if (isset($_GET['aksi'])) {

    $aksi = $_GET['aksi'];

    // =========================================================================
    // AKSI: TAMBAH (UPLOAD FOTO)
    // =========================================================================
    if ($aksi == 'tambah') {
        
        $id_wisata = mysqli_real_escape_string($koneksi, $_POST['id_wisata']);
        
        // Cek apakah ada file yang di-upload
        if (isset($_FILES['foto'])) {
            
            $jumlah_file = count($_FILES['foto']['name']);
            
            // Loop sebanyak file yang di-upload
            for ($i = 0; $i < $jumlah_file; $i++) {
                
                // Cek jika ada error pada file
                if ($_FILES['foto']['error'][$i] == 0) {
                    
                    $nama_asli = $_FILES['foto']['name'][$i];
                    $tmp_name = $_FILES['foto']['tmp_name'][$i];
                    
                    // Buat nama unik
                    $extension = pathinfo($nama_asli, PATHINFO_EXTENSION);
                    $nama_file_baru = "galeri_" . uniqid() . "_" . time() . "_" . $i . "." . $extension;
                    $target_file = $target_dir . $nama_file_baru;

                    // Pindahkan file
                    if (move_uploaded_file($tmp_name, $target_file)) {
                        
                        // Jika berhasil, INSERT ke database
                        $sql = "INSERT INTO galeri_foto (id_wisata, nama_file_foto) 
                                VALUES ($id_wisata, '$nama_file_baru')";
                        mysqli_query($koneksi, $sql);
                        
                    } else {
                        // Gagal pindah file
                    }
                }
            } // Akhir loop
            
            // Redirect kembali ke halaman galeri
            header('Location: tampil.php?id_wisata=' . $id_wisata . '&pesan=upload_sukses');
            exit;
            
        } else {
            // Tidak ada file
            header('Location: tampil.php?id_wisata=' . $id_wisata . '&pesan=tidak_ada_file');
            exit;
        }

    // =========================================================================
    // AKSI: HAPUS
    // =========================================================================
    } elseif ($aksi == 'hapus') {
        
        $id_foto = mysqli_real_escape_string($koneksi, $_GET['id_foto']);
        $id_wisata = mysqli_real_escape_string($koneksi, $_GET['id_wisata']); // Untuk redirect

        // 1. Ambil nama file dari DB
        $sql_get = "SELECT nama_file_foto FROM galeri_foto WHERE id_foto = $id_foto";
        $query_get = mysqli_query($koneksi, $sql_get);
        
        if (mysqli_num_rows($query_get) == 1) {
            $data_foto = mysqli_fetch_assoc($query_get);
            $file_untuk_dihapus = $data_foto['nama_file_foto'];

            // 2. Hapus data dari DB
            $sql_del = "DELETE FROM galeri_foto WHERE id_foto = $id_foto";
            if (mysqli_query($koneksi, $sql_del)) {
                
                // 3. Hapus file fisik dari folder
                if (!empty($file_untuk_dihapus) && file_exists($target_dir . $file_untuk_dihapus)) {
                    unlink($target_dir . $file_untuk_dihapus);
                }
                
                header('Location: tampil.php?id_wisata=' . $id_wisata . '&pesan=hapus_sukses');
                exit;
            } else {
                // Gagal hapus DB
                header('Location: tampil.php?id_wisata=' . $id_wisata . '&pesan=hapus_gagal_db');
                exit;
            }
        }
    }

} else {
    header('Location: ../wisata/tampil.php');
    exit;
}
?>
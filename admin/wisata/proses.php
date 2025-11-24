<?php
/*
 * File proses.php (Modul Wisata)
 * Menangani C, U, D data tempat_wisata
 * Termasuk logika UPLOAD FILE
 */

// 1. CEK LOGIN (wajib)
include '../cek_login.php';

// 2. KONEKSI DATABASE (wajib)
include '../koneksi.php';

// 3. Tentukan PATH FOLDER UPLOAD
// Perhatikan: ../../ (dua level naik)
// Dari: admin/wisata/ -> ke admin/ -> ke pariwisata/ -> lalu assets/uploads/
$target_dir = "../../assets/uploads/";

// 4. Cek apakah ada parameter 'aksi' yang dikirim
if (isset($_GET['aksi'])) {

    $aksi = $_GET['aksi'];

    // =========================================================================
    // AKSI: TAMBAH (CREATE)
    // =========================================================================
    if ($aksi == 'tambah') {
        
        // Ambil data teks dari form
        $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
        $nama_wisata = mysqli_real_escape_string($koneksi, $_POST['nama_wisata']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_lengkap']);
        
        $nama_file_foto = ""; // Default: string kosong jika tidak ada foto

        // --- PROSES UPLOAD FOTO ---
        // Cek apakah ada file yang di-upload (error == 0 berarti sukses)
        if (isset($_FILES['foto_utama']) && $_FILES['foto_utama']['error'] == 0) {
            
            // 1. Buat nama file yang unik
            // Ambil ekstensi file (cth: .jpg)
            $extension = pathinfo($_FILES['foto_utama']['name'], PATHINFO_EXTENSION);
            // Buat nama unik (prefix unik + waktu)
            $nama_file_foto = "wisata_" . uniqid() . "_" . time() . "." . $extension;
            
            // 2. Tentukan path lengkap file tujuan
            $target_file = $target_dir . $nama_file_foto;

            // 3. Pindahkan file dari temp ke folder uploads
            if (move_uploaded_file($_FILES['foto_utama']['tmp_name'], $target_file)) {
                // File berhasil di-upload, $nama_file_foto sudah siap
            } else {
                // Upload gagal
                header('Location: tambah.php?pesan=upload_gagal');
                exit;
            }
        }
        // --- AKHIR PROSES UPLOAD FOTO ---

        // Buat query SQL untuk INSERT (termasuk nama file foto)
        $sql = "INSERT INTO tempat_wisata 
                (id_kategori, nama_wisata, deskripsi_lengkap, alamat, foto_utama) 
                VALUES 
                ('$id_kategori', '$nama_wisata', '$deskripsi', '$alamat', '$nama_file_foto')";

        $query = mysqli_query($koneksi, $sql);

        if ($query) {
            header('Location: tampil.php?pesan=tambah_sukses');
            exit;
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    
    // =========================================================================
    // AKSI: EDIT (UPDATE)
    // =========================================================================
    } elseif ($aksi == 'edit') {
        
        // Ambil data teks
        $id_wisata = mysqli_real_escape_string($koneksi, $_POST['id_wisata']);
        $id_kategori = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);
        $nama_wisata = mysqli_real_escape_string($koneksi, $_POST['nama_wisata']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi_lengkap']);

        // Siapkan query update HANYA untuk teks dulu
        $sql = "UPDATE tempat_wisata SET 
                    id_kategori = '$id_kategori', 
                    nama_wisata = '$nama_wisata', 
                    deskripsi_lengkap = '$deskripsi', 
                    alamat = '$alamat' 
                "; // (Query ini belum selesai, kita cek foto dulu)

        // Cek apakah user meng-upload FOTO BARU
        if (isset($_FILES['foto_utama']) && $_FILES['foto_utama']['error'] == 0) {
            
            // --- PROSES UPLOAD FOTO BARU ---
            $extension = pathinfo($_FILES['foto_utama']['name'], PATHINFO_EXTENSION);
            $nama_file_baru = "wisata_" . uniqid() . "_" . time() . "." . $extension;
            $target_file = $target_dir . $nama_file_baru;

            if (move_uploaded_file($_FILES['foto_utama']['tmp_name'], $target_file)) {
                
                // Ambil nama file lama untuk dihapus
                $sql_get_old_foto = "SELECT foto_utama FROM tempat_wisata WHERE id_wisata = $id_wisata";
                $query_old_foto = mysqli_query($koneksi, $sql_get_old_foto);
                $data_old_foto = mysqli_fetch_assoc($query_old_foto);
                $file_lama = $data_old_foto['foto_utama'];
                
                // Hapus file lama jika ada
                if (!empty($file_lama) && file_exists($target_dir . $file_lama)) {
                    unlink($target_dir . $file_lama);
                }

                // Tambahkan update kolom 'foto_utama' ke query SQL
                $sql .= ", foto_utama = '$nama_file_baru' ";

            } else {
                header('Location: edit.php?id=' . $id_wisata . '&pesan=upload_gagal');
                exit;
            }
        }
        // Jika tidak ada foto baru, query $sql tidak akan diubah
        // (Kolom foto_utama tidak akan di-update)

        // Selesaikan query SQL dengan WHERE
        $sql .= " WHERE id_wisata = $id_wisata";

        // Eksekusi query
        $query = mysqli_query($koneksi, $sql);

        if ($query) {
            header('Location: tampil.php?pesan=edit_sukses');
            exit;
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }

    // =========================================================================
    // AKSI: HAPUS (DELETE)
    // =========================================================================
    } elseif ($aksi == 'hapus') {
        
        $id_wisata = mysqli_real_escape_string($koneksi, $_GET['id']);

        // 1. Ambil nama file foto SEBELUM data dihapus
        $sql_get_foto = "SELECT foto_utama FROM tempat_wisata WHERE id_wisata = $id_wisata";
        $query_get_foto = mysqli_query($koneksi, $sql_get_foto);
        
        if(mysqli_num_rows($query_get_foto) == 1) {
            $data_foto = mysqli_fetch_assoc($query_get_foto);
            $file_untuk_dihapus = $data_foto['foto_utama'];
            
            // 2. Hapus data dari database
            $sql_delete = "DELETE FROM tempat_wisata WHERE id_wisata = $id_wisata";
            $query_delete = mysqli_query($koneksi, $sql_delete);

            if ($query_delete) {
                // 3. Jika data di DB berhasil dihapus, hapus file fotonya
                if (!empty($file_untuk_dihapus) && file_exists($target_dir . $file_untuk_dihapus)) {
                    unlink($target_dir . $file_untuk_dihapus);
                }
                
                // (Catatan: Data di tabel 'galeri_foto' & 'ulasan' akan otomatis terhapus
                //  jika Anda mengatur FOREIGN KEY dengan 'ON DELETE CASCADE' saat membuat tabel)
                
                header('Location: tampil.php?pesan=hapus_sukses');
                exit;
            } else {
                echo "Error: " . mysqli_error($koneksi);
            }
        } else {
            // Data tidak ditemukan
            header('Location: tampil.php?pesan=data_tidak_ditemukan');
            exit;
        }
    }
    
} else {
    header('Location: tampil.php');
    exit;
}
?>
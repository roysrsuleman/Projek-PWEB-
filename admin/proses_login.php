<?php
/*
 * PROSES LOGIN (VERSI SEDERHANA / TIDAK AMAN)
 * Mengecek password sebagai teks biasa.
 * HANYA UNTUK TESTING.
 */

session_start();
include 'koneksi.php';

// Ambil data (lebih baik tetap pakai mysqli_real_escape_string)
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

// Query yang jauh lebih sederhana (dan rentan)
// Langsung mengecek username DAN password di query
$sql = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
$query = mysqli_query($koneksi, $sql);

// Cek apakah ada baris yang cocok
if (mysqli_num_rows($query) > 0) {
    
    // --- LOGIN BERHASIL ---
    $admin = mysqli_fetch_assoc($query);

    // Buat Session
    $_SESSION['admin_id'] = $admin['id_admin'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['admin_nama'] = $admin['nama_lengkap'];
    $_SESSION['status_login'] = 'sudah_login';

    // Arahkan ke Dashboard
    header("Location: index.php");
    exit;

} else {
    
    // --- LOGIN GAGAL ---
    $_SESSION['error_message'] = "Username atau Password salah.";
    header("Location: login.php");
    exit;
}

?>
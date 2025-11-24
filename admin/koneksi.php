<?php
/*
 * File koneksi.php
 * Digunakan untuk menghubungkan website ke database MySQL.
 */

// --- Konfigurasi Database ---
$db_host = 'localhost';    // Nama host server database (biasanya 'localhost')
$db_user = 'root';         // Username database (default XAMPP adalah 'root')
$db_pass = '';             // Password database (default XAMPP adalah kosong)
$db_name = 'db_pariwisata'; // Nama database yang sudah Anda buat
// ---------------------------

// Buat koneksi menggunakan MySQLi
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (mysqli_connect_errno()) {
    // Jika koneksi gagal, tampilkan pesan error dan hentikan script
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}

// Jika Anda butuh pengaturan zona waktu (opsional tapi disarankan)
date_default_timezone_set('Asia/Makassar');

?>
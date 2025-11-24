<?php
/*
 * File logout.php
 * Berfungsi untuk menghapus semua data session dan mengarahkan
 * kembali ke halaman login.
 */

// 1. Mulai Session
session_start();

// 2. Hapus semua variabel session
session_unset();

// 3. Hancurkan session
session_destroy();

// 4. Arahkan (redirect) kembali ke halaman login dengan pesan
header("Location:../index.php?pesan=logout");
exit;

?>
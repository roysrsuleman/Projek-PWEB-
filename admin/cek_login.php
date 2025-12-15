<?php
/*
 * File cek_login.php
 * Berfungsi sebagai "satpam" untuk setiap halaman admin.
 * File ini harus di-include di baris paling atas.
 */

// Mulai session
session_start();

// Cek apakah user sudah login DAN memiliki role 'admin'
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {

    // Jika tidak ada session (belum login), tendang kembali ke halaman login
    // Jika tidak ada session (belum login), tendang kembali ke halaman login utama
    header("Location: ../login.php?pesan=belum_login");
    exit; // Pastikan script berhenti setelah redirect
}

// Jika session ada dan statusnya 'sudah_login', maka script akan lanjut
// ke kode di bawah include (yaitu kode halaman yang aman).
?>
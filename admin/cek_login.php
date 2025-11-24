<?php
/*
 * File cek_login.php
 * Berfungsi sebagai "satpam" untuk setiap halaman admin.
 * File ini harus di-include di baris paling atas.
 */

// Mulai session
session_start();

// Cek apakah session 'status_login' tidak ada ATAU nilainya bukan 'sudah_login'
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] != 'sudah_login') {
    
    // Jika tidak ada session (belum login), tendang kembali ke halaman login
    header("Location: login.php?pesan=belum_login");
    exit; // Pastikan script berhenti setelah redirect
}

// Jika session ada dan statusnya 'sudah_login', maka script akan lanjut
// ke kode di bawah include (yaitu kode halaman yang aman).
?>
<?php
session_start();
include 'admin/koneksi.php';

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

// --- PROSES REGISTER ---
if ($aksi == "register") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['password_confirm'];

    // 1. Validasi Password Match
    if ($password !== $konfirmasi) {
        header("location:register.php?pesan=password_tidak_sama");
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 2. Cek email duplikat
    $stmt_cek = mysqli_prepare($koneksi, "SELECT email FROM pengguna WHERE email = ?");
    mysqli_stmt_bind_param($stmt_cek, "s", $email);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);

    if (mysqli_stmt_num_rows($stmt_cek) > 0) {
        header("location:register.php?pesan=email_ada");
        exit;
    }
    mysqli_stmt_close($stmt_cek);

    // 3. Insert Data (Tanpa Username)
    $stmt_insert = mysqli_prepare($koneksi, "INSERT INTO pengguna (nama_lengkap, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt_insert, "sss", $nama, $email, $password_hash);

    if (mysqli_stmt_execute($stmt_insert)) {
        header("location:login.php?pesan=terdaftar");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
    mysqli_stmt_close($stmt_insert);
}

// --- PROSES LOGIN ---
elseif ($aksi == "login") {
    $login_input = $_POST['login_input']; // Bisa Username (Admin) atau Email (User)
    $password = $_POST['password'];

    // 1. CEK KE TABEL ADMIN (Login dengan Username)
    $stmt_admin = mysqli_prepare($koneksi, "SELECT * FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt_admin, "s", $login_input);
    mysqli_stmt_execute($stmt_admin);
    $res_admin = mysqli_stmt_get_result($stmt_admin);

    if ($res_admin && mysqli_num_rows($res_admin) > 0) {
        $data = mysqli_fetch_assoc($res_admin);

        // Cek Password Admin (Support Plain Text Legacy '123' atau Hash)
        $is_valid = false;
        if ($password == $data['password']) {
            $is_valid = true; // Plain text match
        } elseif (password_verify($password, $data['password'])) {
            $is_valid = true; // Hash match
        }

        if ($is_valid) {
            $_SESSION['id_pengguna'] = $data['id_admin'];
            $_SESSION['nama_pengguna'] = $data['nama_lengkap'];
            $_SESSION['role'] = 'admin'; // Set role admin explisit
            $_SESSION['status_login'] = true;
            $_SESSION['status_login_admin'] = 'sudah_login'; // Legacy flag

            header("location:admin/index.php");
            exit;
        }
    }
    mysqli_stmt_close($stmt_admin);

    // 2. CEK KE TABEL PENGGUNA (Login dengan Email)
    $stmt_user = mysqli_prepare($koneksi, "SELECT * FROM pengguna WHERE email = ?");
    mysqli_stmt_bind_param($stmt_user, "s", $login_input);
    mysqli_stmt_execute($stmt_user);
    $res_user = mysqli_stmt_get_result($stmt_user);

    if ($res_user && mysqli_num_rows($res_user) > 0) {
        $data = mysqli_fetch_assoc($res_user);
        mysqli_stmt_close($stmt_user); // Close before logic that exits

        if (password_verify($password, $data['password'])) {
            $_SESSION['id_pengguna'] = $data['id_pengguna'];
            $_SESSION['nama_pengguna'] = $data['nama_lengkap'];
            $_SESSION['role'] = 'user'; // Set role user explisit
            $_SESSION['status_login'] = true;
            $_SESSION['status_login_user'] = true; // Legacy flag

            header("location:index.php");
            exit;
        } else {
            header("location:login.php?pesan=gagal");
            exit;
        }
    } else {
        mysqli_stmt_close($stmt_user); // Close before exit
        // Tidak ketemu di Admin maupun User
        header("location:login.php?pesan=gagal");
        exit;
    }
}

// --- PROSES LOGOUT ---
elseif ($aksi == "logout") {
    session_destroy();
    session_unset();
    header("location:login.php");
    exit;
}
?>
<?php
/*
 * File: admin/includes/header_admin.php
 * Template "Atas" untuk semua halaman admin
 * CATATAN: File ini TIDAK memanggil cek_login.php atau koneksi.php.
 * File-file itu harus dipanggil oleh halaman utamanya.
 */
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo isset($page_title) ? $page_title : 'Dashboard Admin'; ?> - Pariwisata</title>

    <link href="/WISATA/admin/assets_sbadmin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="/WISATA/admin/assets_sbadmin/css/sb-admin-2.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="/WISATA/admin/assets_sbadmin/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>
</head>

<body id="page-top">
    <div id="wrapper">

        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar"
            style="background: linear-gradient(135deg, #059669 0%, #0891b2 100%);">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/WISATA/admin/index.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-globe-asia fa-2x"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Pariwisata <br><small
                        style="font-size: 0.7rem; letter-spacing: 2px;">PANEL</small></div>
            </a>
            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link" href="/WISATA/admin/index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <hr class="sidebar-divider">

            <div class="sidebar-heading">Manajemen Konten</div>

            <li class="nav-item">
                <a class="nav-link" href="/WISATA/admin/kategori/tampil.php">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>Kelola Kategori</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/WISATA/admin/wisata/tampil.php">
                    <i class="fas fa-fw fa-map-marked-alt"></i>
                    <span>Kelola Tempat Wisata</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/WISATA/admin/ulasan/tampil.php">
                    <i class="fas fa-fw fa-comments"></i>
                    <span>Kelola Ulasan</span></a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?php echo htmlspecialchars($_SESSION['nama_pengguna']); ?>
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="/WISATA/admin/assets_sbadmin/img/undraw_profile.svg" alt="Admin Profile">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <div class="container-fluid">
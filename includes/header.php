<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<?php include 'header_meta.php'; ?>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold ls-2 d-flex align-items-center" href="index.php">
                <i class="bi bi-geo-fill text-success me-2 fs-4"></i>HulonTrip
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>"
                            href="index.php">Home</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($currentPage == 'daftar_wisata.php' || $currentPage == 'detail_wisata.php') ? 'active' : ''; ?>"
                            href="daftar_wisata.php">Destinations</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>

                <div class="d-flex align-items-center">
                    <?php if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true): ?>

                        <div class="dropdown">
                            <a class="text-dark fw-bold text-decoration-none dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown">
                                <?php echo htmlspecialchars($_SESSION['nama_pengguna']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border shadow-sm mt-3 p-2" style="font-size:0.9rem;">
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <li><a class="dropdown-item rounded" href="admin/index.php">Dashboard</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item rounded text-danger" href="admin/logout.php">Logout</a></li>
                            </ul>
                        </div>

                    <?php else: ?>
                        <a class="btn-minimal" href="login.php">Log In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Spacer for fixed navbar -->
    <div style="height: 70px;"></div>
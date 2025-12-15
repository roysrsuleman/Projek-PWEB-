<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'includes/header_meta.php';
?>

<body>

    <?php
    if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true) {
        if ($_SESSION['role'] == 'admin') {
            echo "
    <script>location.href = 'admin/index.php';</script>";
        } else {
            echo "
    <script>location.href = 'index.php';</script>";
        }
    }
    ?>

    <div class="login-container">
        <div class="login-wrapper shadow-lg">
            <div class="row g-0 w-100">
                <!-- Left Side (Welcome) -->
                <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center bg-login-accent">
                    <div class="login-left-content text-center">
                        <div class="mb-4">
                            <i class="bi bi-geo-alt-fill fs-1 text-success"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Selamat Datang!</h2>
                        <p class="mb-4 text-muted" style="max-width: 300px; margin: 0 auto;">
                            Temukan keindahan alam nusantara dan rencanakan petualangan tak terlupakan bersama kami.
                        </p>

                        <!-- Decorative visuals/avatars if needed, or just simple text -->
                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <div class="bg-white p-2 rounded-circle shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-camera text-success"></i>
                            </div>
                            <div class="bg-white p-2 rounded-circle shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-map text-warning"></i>
                            </div>
                            <div class="bg-white p-2 rounded-circle shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-heart text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side (Form) -->
                <div class="col-md-6 bg-white">
                    <div class="login-form-section">
                        <div class="mb-5">
                            <h3 class="fw-bold mb-1">Masuk</h3>
                            <p class="text-muted small">Silakan login untuk melanjutkan.</p>
                        </div>

                        <?php
                        if (isset($_GET['pesan'])) {
                            if ($_GET['pesan'] == "gagal")
                                echo "<div class='alert alert-danger py-2 small'>Login Gagal! Cek email/password.</div>";
                            if ($_GET['pesan'] == "terdaftar")
                                echo "<div class='alert alert-success py-2 small'>Berhasil daftar! Silakan login.</div>";
                            if ($_GET['pesan'] == "belum_login") {
                                // Pesan sesi habis dihapus sesuai request
                            }
                        }
                        ?>

                        <form action="proses_auth.php?aksi=login" method="POST">
                            <div class="mb-3 text-start">
                                <label class="form-label small fw-bold text-muted">Email</label>
                                <input type="text" name="login_input" class="form-control-custom" required
                                    placeholder="name@example.com" style="border-radius: 8px;">
                            </div>
                            <div class="mb-4 text-start position-relative">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-bold text-muted">Password</label>
                                </div>
                                <input type="password" name="password" id="loginPass" class="form-control-custom pe-5"
                                    required placeholder="••••••••" style="border-radius: 8px;">
                                <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3 mt-3 cursor-pointer text-muted toggle-password"
                                    data-target="loginPass" style="cursor: pointer;"></i>
                            </div>

                            <button type="submit" class="btn-tourism w-100 py-3 shadow-sm text-uppercase ls-1"
                                style="border-radius: 12px; background-color: var(--color-primary);">
                                Masuk
                            </button>
                        </form>

                        <div class="mt-4 text-center">
                            <small class="text-muted">Belum punya akun? <a href="register.php"
                                    class="fw-bold text-success">Daftar disini</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Password Visibility
        document.querySelectorAll('.toggle-password').forEach(item => {
            item.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);

                if (input.type === "password") {
                    input.type = "text";
                    this.classList.remove('bi-eye-slash');
                    this.classList.add('bi-eye');
                } else {
                    input.type = "password";
                    this.classList.remove('bi-eye');
                    this.classList.add('bi-eye-slash');
                }
            });
        });
    </script>
</body>

</html>
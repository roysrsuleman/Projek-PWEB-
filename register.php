<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'includes/header_meta.php';
?>

<body>

    <?php
    // Redirect jika sudah login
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

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1" style="color: var(--color-primary);">Buat Akun Baru</h4>
                <p class="text-muted small">Bergabunglah dan mulai jelajahi dunia baru.</p>
            </div>

            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == "gagal")
                    echo "<div class='alert alert-danger py-2 small'>Pendaftaran gagal! Coba lagi.</div>";
            }
            ?>

            <form action="proses_auth.php?aksi=register" method="POST">
                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control-custom" required placeholder="John Doe">
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label small fw-bold text-muted">Email</label>
                    <input type="email" name="email" class="form-control-custom" required
                        placeholder="email@example.com">
                </div>

                <!-- Username field removed -->

                <div class="mb-3 text-start position-relative">
                    <label class="form-label small fw-bold text-muted">Password</label>
                    <input type="password" name="password" id="passInput" class="form-control-custom pe-5" required
                        placeholder="••••••••">
                    <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3 mt-3 cursor-pointer text-muted toggle-password"
                        data-target="passInput" style="cursor: pointer;"></i>
                </div>

                <div class="mb-4 text-start position-relative">
                    <label class="form-label small fw-bold text-muted">Konfirmasi Password</label>
                    <input type="password" name="password_confirm" id="passConfirmInput"
                        class="form-control-custom pe-5" required placeholder="••••••••">
                    <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3 mt-3 cursor-pointer text-muted toggle-password"
                        data-target="passConfirmInput" style="cursor: pointer;"></i>
                </div>

                <button type="submit" class="btn-tourism w-100 py-3 shadow-sm text-uppercase ls-1">Daftar
                    Sekarang</button>
            </form>

            <div class="mt-4 text-center">
                <small class="text-muted">Sudah punya akun? <a href="login.php" class="fw-bold"
                        style="color: var(--color-secondary);">Masuk disini</a></small>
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Sistem Pariwisata</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* CSS kustom untuk halaman login */
        body {
            /* Membuat background sedikit abu-abu */
            background-color: #f8f9fa;
        }

        .login-container {
            /* Mengatur tinggi minimal agar bisa di-tengah-kan secara vertikal */
            min-height: 100vh;
        }

        .login-card {
            /* Menambah bayangan yang lebih besar agar terlihat "pop" */
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
            border: none;
        }
    </style>
</head>
<body>

    <div class="container-fluid d-flex justify-content-center align-items-center login-container">
        
        <div class="col-md-5 col-lg-4">
            
            <div class="card login-card rounded-3">
                
                <div class="card-body p-4 p-md-5">
                    
                    <div class="text-center mb-4">
                        <i class="bi bi-person-circle fs-1 text-primary"></i>
                        <h3 class="fw-bold mb-0 mt-2">Admin Login</h3>
                        <p class="text-muted">Sistem Informasi Pariwisata</p>
                    </div>
                    <?php
                    // TAMBAHKAN KODE INI
                    // Cek apakah ada session error_message
                    session_start(); // Mulai session untuk membaca pesan
                    if (isset($_SESSION['error_message'])) {
                        // Tampilkan pesan error dengan Alert Bootstrap
                        echo '
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            ' . $_SESSION['error_message'] . '
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        ';
                        
                        // Hapus session error_message agar tidak muncul lagi
                        unset($_SESSION['error_message']);
                    }
                    // AKHIR KODE TAMBAHAN
                    ?>
                    <form action="proses_login.php" method="POST">
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                            <label for="username">
                                <i class="bi bi-person me-2"></i>Username
                            </label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                            <label for="password">
                                <i class="bi bi-lock me-2"></i>Password
                            </label>
                        </div>
                        
                        <div class="d-grid">
                            <button class="btn btn-primary btn-lg fw-bold" type="submit">LOGIN</button>
                        </div>
                        
                    </form>
                    
                </div>
            </div>
            
            <div class="text-center mt-3">
                <small class="text-muted">© <?php echo date('Y'); ?> Proyek Pariwisata</small>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// 1. Sertakan file koneksi & cek login
// (Jalur: ../ artinya "naik satu folder" dari 'kategori' ke 'admin')
include '../cek_login.php';
include '../koneksi.php';

// 2. Set Judul Halaman (untuk <title> di header)
$page_title = 'Tambah Kategori Baru';

// 3. Panggil Header (Template SB Admin)
// (Jalur: ../)
include '../includes/header_admin.php';
?>

<h1 class="h3 mb-4 text-gray-800"><?php echo $page_title; ?></h1>

<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Tambah Kategori</h6>
            </div>
            <div class="card-body">
                <form action="proses.php?aksi=tambah" method="POST">
                    
                    <div class="form-group mb-3">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" 
                               placeholder="Contoh: Wisata Alam" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="deskripsi_kategori">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi_kategori" name="deskripsi_kategori" 
                                  rows="4" placeholder="Jelaskan sedikit tentang kategori ini..."></textarea>
                    </div>
                    
                    <div class="text-right"> <a href="tampil.php" class="btn btn-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// 5. Panggil Footer (Template SB Admin)
// (Jalur: ../)
include '../includes/footer_admin.php';
?>
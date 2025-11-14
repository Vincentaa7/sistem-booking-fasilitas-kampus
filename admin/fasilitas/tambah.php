<?php
/**
 * Halaman Tambah Fasilitas - Admin
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once '../../config/config.php';
require_admin();

$page_title = 'Tambah Fasilitas';

// Proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = escape($_POST['nama']);
    $jenis = escape($_POST['jenis']);
    $lokasi = escape($_POST['lokasi']);
    $kapasitas = (int)$_POST['kapasitas'];
    $deskripsi = escape($_POST['deskripsi']);
    $status = escape($_POST['status']);
    
    // Validasi
    if (empty($nama) || empty($jenis) || empty($lokasi) || empty($kapasitas) || empty($deskripsi)) {
        set_flash('error', 'Semua field harus diisi');
    } elseif ($kapasitas <= 0) {
        set_flash('error', 'Kapasitas harus lebih dari 0');
    } else {
        $query = "INSERT INTO fasilitas (nama, jenis, lokasi, kapasitas, deskripsi, status) 
                  VALUES ('$nama', '$jenis', '$lokasi', $kapasitas, '$deskripsi', '$status')";
        
        if (query($query)) {
            // Log aktivitas
            $user_id = $_SESSION['user_id'];
            $aksi = 'Tambah Fasilitas';
            $detail = "Admin menambahkan fasilitas: $nama";
            query("INSERT INTO log_aktivitas (user_id, aksi, detail) VALUES ($user_id, '$aksi', '$detail')");
            
            set_flash('success', 'Fasilitas berhasil ditambahkan');
            redirect(BASE_URL . 'admin/fasilitas/index.php');
        } else {
            set_flash('error', 'Gagal menambahkan fasilitas');
        }
    }
}

include '../includes/header.php';
?>

<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-plus-circle"></i> Tambah Fasilitas</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Fasilitas</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <?php echo get_flash(); ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Fasilitas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" 
                                   placeholder="Contoh: Lab Komputer 1" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis" class="form-label">Jenis Fasilitas <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis" name="jenis" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Lab">Lab</option>
                                    <option value="Kelas">Kelas</option>
                                    <option value="Aula">Aula</option>
                                    <option value="Ruang Rapat">Ruang Rapat</option>
                                    <option value="Ruang Seminar">Ruang Seminar</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="kapasitas" class="form-label">Kapasitas (orang) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                                       min="1" placeholder="Contoh: 40" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" 
                                   placeholder="Contoh: Gedung A Lantai 2" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" 
                                      placeholder="Jelaskan fasilitas yang tersedia..." required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Panduan</h6>
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li>Isi semua field yang bertanda <span class="text-danger">*</span></li>
                        <li>Nama fasilitas harus unik dan jelas</li>
                        <li>Pilih jenis fasilitas yang sesuai</li>
                        <li>Kapasitas dalam satuan orang</li>
                        <li>Lokasi harus spesifik (gedung, lantai)</li>
                        <li>Deskripsi jelaskan fasilitas yang tersedia</li>
                        <li>Status "Aktif" agar bisa dibooking</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


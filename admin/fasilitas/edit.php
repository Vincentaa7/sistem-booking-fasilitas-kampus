<?php
/**
 * Halaman Edit Fasilitas - Admin
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once '../../config/config.php';
require_admin();

$page_title = 'Edit Fasilitas';

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data fasilitas
$query = "SELECT * FROM fasilitas WHERE id = $id";
$result = query($query);

if (num_rows($result) === 0) {
    set_flash('error', 'Fasilitas tidak ditemukan');
    redirect(BASE_URL . 'admin/fasilitas/index.php');
}

$fasilitas = fetch_assoc($result);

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
        $query = "UPDATE fasilitas SET 
                  nama = '$nama',
                  jenis = '$jenis',
                  lokasi = '$lokasi',
                  kapasitas = $kapasitas,
                  deskripsi = '$deskripsi',
                  status = '$status'
                  WHERE id = $id";
        
        if (query($query)) {
            // Log aktivitas
            $user_id = $_SESSION['user_id'];
            $aksi = 'Edit Fasilitas';
            $detail = "Admin mengedit fasilitas: $nama";
            query("INSERT INTO log_aktivitas (user_id, aksi, detail) VALUES ($user_id, '$aksi', '$detail')");
            
            set_flash('success', 'Fasilitas berhasil diupdate');
            redirect(BASE_URL . 'admin/fasilitas/index.php');
        } else {
            set_flash('error', 'Gagal mengupdate fasilitas');
        }
    }
}

include '../includes/header.php';
?>

<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-pencil"></i> Edit Fasilitas</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Fasilitas</a></li>
                    <li class="breadcrumb-item active">Edit</li>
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
                                   value="<?php echo htmlspecialchars($fasilitas['nama']); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis" class="form-label">Jenis Fasilitas <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis" name="jenis" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Lab" <?php echo $fasilitas['jenis'] === 'Lab' ? 'selected' : ''; ?>>Lab</option>
                                    <option value="Kelas" <?php echo $fasilitas['jenis'] === 'Kelas' ? 'selected' : ''; ?>>Kelas</option>
                                    <option value="Aula" <?php echo $fasilitas['jenis'] === 'Aula' ? 'selected' : ''; ?>>Aula</option>
                                    <option value="Ruang Rapat" <?php echo $fasilitas['jenis'] === 'Ruang Rapat' ? 'selected' : ''; ?>>Ruang Rapat</option>
                                    <option value="Ruang Seminar" <?php echo $fasilitas['jenis'] === 'Ruang Seminar' ? 'selected' : ''; ?>>Ruang Seminar</option>
                                    <option value="Lainnya" <?php echo $fasilitas['jenis'] === 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="kapasitas" class="form-label">Kapasitas (orang) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                                       min="1" value="<?php echo $fasilitas['kapasitas']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" 
                                   value="<?php echo htmlspecialchars($fasilitas['lokasi']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo htmlspecialchars($fasilitas['deskripsi']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif" <?php echo $fasilitas['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?php echo $fasilitas['status'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


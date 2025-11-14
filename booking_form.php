<?php
/**
 * Halaman Form Booking Fasilitas
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

// Harus login dan bukan admin
require_login();
if (is_admin()) {
    set_flash('error', 'Admin tidak dapat melakukan booking');
    redirect(BASE_URL . 'admin/index.php');
}

$page_title = 'Booking Fasilitas';

// Ambil daftar fasilitas aktif
$fasilitas_list = fetch_all(query("SELECT * FROM fasilitas WHERE status = 'aktif' ORDER BY nama ASC"));

// Fasilitas yang dipilih (jika ada)
$selected_fasilitas = isset($_GET['fasilitas_id']) ? (int)$_GET['fasilitas_id'] : 0;

// Proses form booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fasilitas_id = (int)$_POST['fasilitas_id'];
    $tanggal = escape($_POST['tanggal']);
    $jam_mulai = escape($_POST['jam_mulai']);
    $jam_selesai = escape($_POST['jam_selesai']);
    $keperluan = escape($_POST['keperluan']);
    $user_id = $_SESSION['user_id'];
    
    // Validasi
    $errors = [];
    
    if (empty($fasilitas_id)) {
        $errors[] = 'Pilih fasilitas';
    }
    
    if (empty($tanggal)) {
        $errors[] = 'Pilih tanggal';
    } elseif (strtotime($tanggal) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Tanggal tidak boleh di masa lalu';
    }
    
    if (empty($jam_mulai) || empty($jam_selesai)) {
        $errors[] = 'Pilih jam mulai dan selesai';
    } elseif ($jam_mulai >= $jam_selesai) {
        $errors[] = 'Jam selesai harus lebih besar dari jam mulai';
    }
    
    if (empty($keperluan)) {
        $errors[] = 'Isi keperluan booking';
    }
    
    // Cek bentrok jadwal
    if (empty($errors)) {
        $query_check = "SELECT id FROM booking 
                        WHERE fasilitas_id = $fasilitas_id 
                        AND tanggal = '$tanggal'
                        AND status IN ('pending', 'disetujui')
                        AND (
                            (jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')
                        )";
        $result_check = query($query_check);
        
        if (num_rows($result_check) > 0) {
            $errors[] = 'Jadwal bentrok dengan booking lain. Silakan pilih waktu lain';
        }
    }
    
    if (empty($errors)) {
        // Generate kode booking
        $kode_booking = generate_kode_booking();
        
        // Insert booking
        $query = "INSERT INTO booking (kode_booking, user_id, fasilitas_id, tanggal, jam_mulai, jam_selesai, keperluan, status) 
                  VALUES ('$kode_booking', $user_id, $fasilitas_id, '$tanggal', '$jam_mulai', '$jam_selesai', '$keperluan', 'pending')";
        
        if (query($query)) {
            // Log aktivitas
            $aksi = 'Booking Fasilitas';
            $detail = "User mengajukan booking dengan kode $kode_booking";
            query("INSERT INTO log_aktivitas (user_id, aksi, detail) VALUES ($user_id, '$aksi', '$detail')");
            
            set_flash('success', 'Booking berhasil diajukan dengan kode ' . $kode_booking . '. Silakan tunggu persetujuan admin');
            redirect(BASE_URL . 'my_booking.php');
        } else {
            set_flash('error', 'Booking gagal. Silakan coba lagi');
        }
    } else {
        set_flash('error', implode('<br>', $errors));
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-calendar-plus"></i> Form Booking Fasilitas</h4>
                </div>
                <div class="card-body">
                    <?php echo get_flash(); ?>
                    
                    <form method="POST" action="" id="bookingForm">
                        <div class="mb-3">
                            <label for="fasilitas_id" class="form-label">Pilih Fasilitas <span class="text-danger">*</span></label>
                            <select class="form-select" id="fasilitas_id" name="fasilitas_id" required>
                                <option value="">-- Pilih Fasilitas --</option>
                                <?php foreach ($fasilitas_list as $fasilitas): ?>
                                <option value="<?php echo $fasilitas['id']; ?>" 
                                        <?php echo ($selected_fasilitas == $fasilitas['id']) ? 'selected' : ''; ?>
                                        data-lokasi="<?php echo htmlspecialchars($fasilitas['lokasi']); ?>"
                                        data-kapasitas="<?php echo $fasilitas['kapasitas']; ?>">
                                    <?php echo htmlspecialchars($fasilitas['nama']); ?> - <?php echo htmlspecialchars($fasilitas['jenis']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="fasilitasInfo" class="mt-2 small text-muted"></div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="keperluan" class="form-label">Keperluan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="keperluan" name="keperluan" rows="4" 
                                      placeholder="Jelaskan keperluan booking fasilitas..." required></textarea>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Catatan:</strong> Permohonan booking akan diproses oleh admin. 
                            Anda akan menerima notifikasi status persetujuan.
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Ajukan Booking
                            </button>
                            <a href="fasilitas.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>


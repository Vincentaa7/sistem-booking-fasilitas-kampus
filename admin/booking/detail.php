<?php
/**
 * Halaman Detail Booking - Admin
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once '../../config/config.php';
require_admin();

$page_title = 'Detail Booking';

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data booking
$query = "SELECT b.*, f.nama as nama_fasilitas, f.jenis, f.lokasi, f.kapasitas,
          u.nama as nama_user, u.email as email_user, u.no_hp
          FROM booking b
          JOIN fasilitas f ON b.fasilitas_id = f.id
          JOIN users u ON b.user_id = u.id
          WHERE b.id = $id";
$result = query($query);

if (num_rows($result) === 0) {
    set_flash('error', 'Booking tidak ditemukan');
    redirect(BASE_URL . 'admin/booking/index.php');
}

$booking = fetch_assoc($result);

// Proses aksi (setujui, tolak, selesai)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $catatan_admin = escape($_POST['catatan_admin']);
    
    if ($action === 'setujui') {
        $query = "UPDATE booking SET status = 'disetujui', catatan_admin = '$catatan_admin' WHERE id = $id";
        $message = 'Booking berhasil disetujui';
        $log_detail = "Admin menyetujui booking {$booking['kode_booking']}";
    } elseif ($action === 'tolak') {
        $query = "UPDATE booking SET status = 'ditolak', catatan_admin = '$catatan_admin' WHERE id = $id";
        $message = 'Booking berhasil ditolak';
        $log_detail = "Admin menolak booking {$booking['kode_booking']}";
    } elseif ($action === 'selesai') {
        $query = "UPDATE booking SET status = 'selesai', catatan_admin = '$catatan_admin' WHERE id = $id";
        $message = 'Booking ditandai selesai';
        $log_detail = "Admin menandai booking {$booking['kode_booking']} selesai";
    }
    
    if (isset($query) && query($query)) {
        // Log aktivitas
        $user_id = $_SESSION['user_id'];
        $aksi = 'Proses Booking';
        query("INSERT INTO log_aktivitas (user_id, aksi, detail) VALUES ($user_id, '$aksi', '$log_detail')");
        
        set_flash('success', $message);
        redirect(BASE_URL . 'admin/booking/index.php');
    } else {
        set_flash('error', 'Gagal memproses booking');
    }
}

include '../includes/header.php';

$status_class = [
    'pending' => 'warning',
    'disetujui' => 'success',
    'ditolak' => 'danger',
    'selesai' => 'secondary'
];
$class = isset($status_class[$booking['status']]) ? $status_class[$booking['status']] : 'secondary';
?>

<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-file-text"></i> Detail Booking</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Booking</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <?php echo get_flash(); ?>
    
    <div class="row">
        <div class="col-md-8">
            <!-- Info Booking -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-<?php echo $class; ?> text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-bookmark"></i> <?php echo htmlspecialchars($booking['kode_booking']); ?>
                        </h5>
                        <span class="badge bg-white text-<?php echo $class; ?>">
                            <?php echo ucfirst($booking['status']); ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Informasi Fasilitas</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td width="200"><strong>Nama Fasilitas</strong></td>
                            <td><?php echo htmlspecialchars($booking['nama_fasilitas']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Jenis</strong></td>
                            <td><span class="badge bg-primary"><?php echo htmlspecialchars($booking['jenis']); ?></span></td>
                        </tr>
                        <tr>
                            <td><strong>Lokasi</strong></td>
                            <td><?php echo htmlspecialchars($booking['lokasi']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Kapasitas</strong></td>
                            <td><?php echo $booking['kapasitas']; ?> orang</td>
                        </tr>
                    </table>
                    
                    <hr>
                    
                    <h5 class="card-title">Jadwal Booking</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td width="200"><strong>Tanggal</strong></td>
                            <td><?php echo format_tanggal($booking['tanggal']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Jam Mulai</strong></td>
                            <td><?php echo format_waktu($booking['jam_mulai']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Jam Selesai</strong></td>
                            <td><?php echo format_waktu($booking['jam_selesai']); ?></td>
                        </tr>
                    </table>
                    
                    <hr>
                    
                    <h5 class="card-title">Keperluan</h5>
                    <p><?php echo nl2br(htmlspecialchars($booking['keperluan'])); ?></p>
                    
                    <?php if (!empty($booking['catatan_admin'])): ?>
                    <hr>
                    <h5 class="card-title">Catatan Admin</h5>
                    <div class="alert alert-info">
                        <?php echo nl2br(htmlspecialchars($booking['catatan_admin'])); ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="bi bi-clock-history"></i> Diajukan pada: <?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?>
                    </small>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <!-- Info Pemohon -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-person"></i> Informasi Pemohon</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Nama:</strong><br><?php echo htmlspecialchars($booking['nama_user']); ?></p>
                    <p class="mb-2"><strong>Email:</strong><br><?php echo htmlspecialchars($booking['email_user']); ?></p>
                    <p class="mb-0"><strong>No. HP:</strong><br><?php echo htmlspecialchars($booking['no_hp']); ?></p>
                </div>
            </div>
            
            <!-- Aksi -->
            <?php if ($booking['status'] === 'pending'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0"><i class="bi bi-gear"></i> Proses Booking</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan (opsional)</label>
                            <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="3" 
                                      placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="action" value="setujui" class="btn btn-success"
                                    onclick="return confirm('Setujui booking ini?')">
                                <i class="bi bi-check-circle"></i> Setujui
                            </button>
                            <button type="submit" name="action" value="tolak" class="btn btn-danger"
                                    onclick="return confirm('Tolak booking ini?')">
                                <i class="bi bi-x-circle"></i> Tolak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php elseif ($booking['status'] === 'disetujui'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0"><i class="bi bi-gear"></i> Tandai Selesai</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan (opsional)</label>
                            <textarea class="form-control" id="catatan_admin" name="catatan_admin" rows="3" 
                                      placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" name="action" value="selesai" class="btn btn-secondary"
                                    onclick="return confirm('Tandai booking ini selesai?')">
                                <i class="bi bi-check-all"></i> Tandai Selesai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="d-grid mt-3">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


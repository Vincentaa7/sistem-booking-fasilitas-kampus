<?php
/**
 * Halaman Booking Saya
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

// Harus login dan bukan admin
require_login();
if (is_admin()) {
    redirect(BASE_URL . 'admin/index.php');
}

$page_title = 'Booking Saya';
$user_id = $_SESSION['user_id'];

// Filter status
$status_filter = isset($_GET['status']) ? escape($_GET['status']) : '';

// Query booking user
$query = "SELECT b.*, f.nama as nama_fasilitas, f.jenis, f.lokasi 
          FROM booking b
          JOIN fasilitas f ON b.fasilitas_id = f.id
          WHERE b.user_id = $user_id";

if (!empty($status_filter)) {
    $query .= " AND b.status = '$status_filter'";
}

$query .= " ORDER BY b.created_at DESC";
$booking_list = fetch_all(query($query));

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-list-check"></i> Booking Saya</h2>
            <p class="text-muted">Daftar semua booking yang Anda ajukan</p>
        </div>
    </div>
    
    <?php echo get_flash(); ?>
    
    <!-- Filter Status -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="btn-group" role="group">
                <a href="my_booking.php" class="btn btn-outline-primary <?php echo empty($status_filter) ? 'active' : ''; ?>">
                    Semua
                </a>
                <a href="my_booking.php?status=pending" class="btn btn-outline-warning <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">
                    Pending
                </a>
                <a href="my_booking.php?status=disetujui" class="btn btn-outline-success <?php echo $status_filter === 'disetujui' ? 'active' : ''; ?>">
                    Disetujui
                </a>
                <a href="my_booking.php?status=ditolak" class="btn btn-outline-danger <?php echo $status_filter === 'ditolak' ? 'active' : ''; ?>">
                    Ditolak
                </a>
                <a href="my_booking.php?status=selesai" class="btn btn-outline-secondary <?php echo $status_filter === 'selesai' ? 'active' : ''; ?>">
                    Selesai
                </a>
            </div>
        </div>
    </div>
    
    <!-- Daftar Booking -->
    <?php if (count($booking_list) > 0): ?>
        <div class="row">
            <?php foreach ($booking_list as $booking): 
                $status_class = [
                    'pending' => 'warning',
                    'disetujui' => 'success',
                    'ditolak' => 'danger',
                    'selesai' => 'secondary'
                ];
                $class = isset($status_class[$booking['status']]) ? $status_class[$booking['status']] : 'secondary';
            ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-<?php echo $class; ?> text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong><?php echo htmlspecialchars($booking['kode_booking']); ?></strong>
                            <span class="badge bg-white text-<?php echo $class; ?>">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($booking['nama_fasilitas']); ?></h5>
                        <p class="text-muted small mb-2">
                            <span class="badge bg-primary"><?php echo htmlspecialchars($booking['jenis']); ?></span>
                            <i class="bi bi-geo-alt ms-2"></i> <?php echo htmlspecialchars($booking['lokasi']); ?>
                        </p>
                        
                        <hr>
                        
                        <div class="row small">
                            <div class="col-6 mb-2">
                                <i class="bi bi-calendar"></i> <strong>Tanggal:</strong><br>
                                <?php echo format_tanggal($booking['tanggal']); ?>
                            </div>
                            <div class="col-6 mb-2">
                                <i class="bi bi-clock"></i> <strong>Waktu:</strong><br>
                                <?php echo format_waktu($booking['jam_mulai']); ?> - <?php echo format_waktu($booking['jam_selesai']); ?>
                            </div>
                        </div>
                        
                        <div class="mt-2 small">
                            <strong>Keperluan:</strong><br>
                            <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($booking['keperluan'])); ?></p>
                        </div>
                        
                        <?php if (!empty($booking['catatan_admin'])): ?>
                        <div class="alert alert-info mt-3 mb-0 small">
                            <strong>Catatan Admin:</strong><br>
                            <?php echo nl2br(htmlspecialchars($booking['catatan_admin'])); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-white">
                        <small class="text-muted">
                            <i class="bi bi-clock-history"></i> Diajukan: <?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> 
            <?php if (!empty($status_filter)): ?>
                Tidak ada booking dengan status "<?php echo ucfirst($status_filter); ?>"
            <?php else: ?>
                Anda belum memiliki booking. <a href="booking_form.php">Buat booking sekarang</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>


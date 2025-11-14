<?php
/**
 * Dashboard Admin
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once '../config/config.php';
require_admin();

$page_title = 'Dashboard';

// Statistik
$total_fasilitas = num_rows(query("SELECT id FROM fasilitas"));
$total_fasilitas_aktif = num_rows(query("SELECT id FROM fasilitas WHERE status = 'aktif'"));
$total_booking = num_rows(query("SELECT id FROM booking"));
$total_booking_pending = num_rows(query("SELECT id FROM booking WHERE status = 'pending'"));
$total_booking_disetujui = num_rows(query("SELECT id FROM booking WHERE status = 'disetujui'"));
$total_booking_ditolak = num_rows(query("SELECT id FROM booking WHERE status = 'ditolak'"));
$total_users = num_rows(query("SELECT id FROM users WHERE role = 'user'"));

// Booking terbaru (pending)
$query_booking_pending = "SELECT b.*, f.nama as nama_fasilitas, u.nama as nama_user 
                          FROM booking b
                          JOIN fasilitas f ON b.fasilitas_id = f.id
                          JOIN users u ON b.user_id = u.id
                          WHERE b.status = 'pending'
                          ORDER BY b.created_at DESC
                          LIMIT 5";
$booking_pending_list = fetch_all(query($query_booking_pending));

// Booking hari ini
$today = date('Y-m-d');
$query_booking_today = "SELECT b.*, f.nama as nama_fasilitas, u.nama as nama_user 
                        FROM booking b
                        JOIN fasilitas f ON b.fasilitas_id = f.id
                        JOIN users u ON b.user_id = u.id
                        WHERE b.tanggal = '$today' AND b.status = 'disetujui'
                        ORDER BY b.jam_mulai ASC";
$booking_today_list = fetch_all(query($query_booking_today));

include 'includes/header.php';
?>

<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-speedometer2"></i> Dashboard Admin</h2>
            <p class="text-muted">Selamat datang, <?php echo $_SESSION['nama']; ?></p>
        </div>
    </div>
    
    <?php echo get_flash(); ?>
    
    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Fasilitas</h6>
                            <h2 class="mb-0"><?php echo $total_fasilitas_aktif; ?></h2>
                            <small>dari <?php echo $total_fasilitas; ?> total</small>
                        </div>
                        <i class="bi bi-grid" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
                <div class="card-footer bg-white bg-opacity-25 border-0">
                    <a href="fasilitas/index.php" class="text-white text-decoration-none small">
                        Kelola Fasilitas <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Pending</h6>
                            <h2 class="mb-0"><?php echo $total_booking_pending; ?></h2>
                            <small>perlu diproses</small>
                        </div>
                        <i class="bi bi-clock-history" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
                <div class="card-footer bg-white bg-opacity-25 border-0">
                    <a href="booking/index.php?status=pending" class="text-white text-decoration-none small">
                        Lihat Booking <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Disetujui</h6>
                            <h2 class="mb-0"><?php echo $total_booking_disetujui; ?></h2>
                            <small>booking aktif</small>
                        </div>
                        <i class="bi bi-check-circle" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
                <div class="card-footer bg-white bg-opacity-25 border-0">
                    <a href="booking/index.php?status=disetujui" class="text-white text-decoration-none small">
                        Lihat Booking <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total User</h6>
                            <h2 class="mb-0"><?php echo $total_users; ?></h2>
                            <small>pengguna terdaftar</small>
                        </div>
                        <i class="bi bi-people" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Booking Pending -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Booking Pending</h5>
                </div>
                <div class="card-body">
                    <?php if (count($booking_pending_list) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($booking_pending_list as $booking): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($booking['nama_fasilitas']); ?></h6>
                                        <p class="mb-1 small text-muted">
                                            <i class="bi bi-person"></i> <?php echo htmlspecialchars($booking['nama_user']); ?>
                                        </p>
                                        <p class="mb-0 small">
                                            <i class="bi bi-calendar"></i> <?php echo format_tanggal($booking['tanggal']); ?> | 
                                            <i class="bi bi-clock"></i> <?php echo format_waktu($booking['jam_mulai']); ?> - <?php echo format_waktu($booking['jam_selesai']); ?>
                                        </p>
                                    </div>
                                    <a href="booking/detail.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        Proses
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">Tidak ada booking pending</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Booking Hari Ini -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Booking Hari Ini</h5>
                </div>
                <div class="card-body">
                    <?php if (count($booking_today_list) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($booking_today_list as $booking): ?>
                            <div class="list-group-item px-0">
                                <h6 class="mb-1"><?php echo htmlspecialchars($booking['nama_fasilitas']); ?></h6>
                                <p class="mb-1 small text-muted">
                                    <i class="bi bi-person"></i> <?php echo htmlspecialchars($booking['nama_user']); ?>
                                </p>
                                <p class="mb-0 small">
                                    <i class="bi bi-clock"></i> <?php echo format_waktu($booking['jam_mulai']); ?> - <?php echo format_waktu($booking['jam_selesai']); ?>
                                </p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">Tidak ada booking hari ini</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>


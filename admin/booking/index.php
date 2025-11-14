<?php
/**
 * Halaman Daftar Booking - Admin
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once '../../config/config.php';
require_admin();

$page_title = 'Kelola Booking';

// Filter
$status_filter = isset($_GET['status']) ? escape($_GET['status']) : '';
$tanggal_filter = isset($_GET['tanggal']) ? escape($_GET['tanggal']) : '';

// Query booking
$query = "SELECT b.*, f.nama as nama_fasilitas, f.jenis, u.nama as nama_user, u.email as email_user 
          FROM booking b
          JOIN fasilitas f ON b.fasilitas_id = f.id
          JOIN users u ON b.user_id = u.id
          WHERE 1=1";

if (!empty($status_filter)) {
    $query .= " AND b.status = '$status_filter'";
}

if (!empty($tanggal_filter)) {
    $query .= " AND b.tanggal = '$tanggal_filter'";
}

$query .= " ORDER BY b.created_at DESC";
$booking_list = fetch_all(query($query));

include '../includes/header.php';
?>

<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-calendar-check"></i> Kelola Booking</h2>
        </div>
    </div>
    
    <?php echo get_flash(); ?>
    
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" name="status" id="status">
                        <option value="">Semua Status</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="disetujui" <?php echo $status_filter === 'disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                        <option value="ditolak" <?php echo $status_filter === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                        <option value="selesai" <?php echo $status_filter === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" id="tanggal" value="<?php echo $tanggal_filter; ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Statistik Cepat -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h3 class="text-warning"><?php echo num_rows(query("SELECT id FROM booking WHERE status = 'pending'")); ?></h3>
                    <p class="mb-0 small">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h3 class="text-success"><?php echo num_rows(query("SELECT id FROM booking WHERE status = 'disetujui'")); ?></h3>
                    <p class="mb-0 small">Disetujui</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <h3 class="text-danger"><?php echo num_rows(query("SELECT id FROM booking WHERE status = 'ditolak'")); ?></h3>
                    <p class="mb-0 small">Ditolak</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-secondary">
                <div class="card-body text-center">
                    <h3 class="text-secondary"><?php echo num_rows(query("SELECT id FROM booking WHERE status = 'selesai'")); ?></h3>
                    <p class="mb-0 small">Selesai</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabel Booking -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Booking</th>
                            <th>Pemohon</th>
                            <th>Fasilitas</th>
                            <th>Tanggal & Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($booking_list) > 0): ?>
                            <?php foreach ($booking_list as $booking): 
                                $status_class = [
                                    'pending' => 'warning',
                                    'disetujui' => 'success',
                                    'ditolak' => 'danger',
                                    'selesai' => 'secondary'
                                ];
                                $class = isset($status_class[$booking['status']]) ? $status_class[$booking['status']] : 'secondary';
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($booking['kode_booking']); ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($booking['nama_user']); ?><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($booking['email_user']); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($booking['nama_fasilitas']); ?><br>
                                    <span class="badge bg-primary small"><?php echo htmlspecialchars($booking['jenis']); ?></span>
                                </td>
                                <td>
                                    <i class="bi bi-calendar"></i> <?php echo format_tanggal($booking['tanggal']); ?><br>
                                    <i class="bi bi-clock"></i> <?php echo format_waktu($booking['jam_mulai']); ?> - <?php echo format_waktu($booking['jam_selesai']); ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $class; ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="detail.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada data booking</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


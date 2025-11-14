<?php
/**
 * Halaman Detail Fasilitas
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

// Ambil ID fasilitas
$fasilitas_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data fasilitas
$query = "SELECT * FROM fasilitas WHERE id = $fasilitas_id AND status = 'aktif'";
$result = query($query);

if (num_rows($result) === 0) {
    set_flash('error', 'Fasilitas tidak ditemukan');
    redirect(BASE_URL . 'fasilitas.php');
}

$fasilitas = fetch_assoc($result);
$page_title = $fasilitas['nama'];

// Ambil jadwal booking untuk fasilitas ini (7 hari ke depan)
$today = date('Y-m-d');
$end_date = date('Y-m-d', strtotime('+7 days'));
$query_booking = "SELECT * FROM booking 
                  WHERE fasilitas_id = $fasilitas_id 
                  AND tanggal BETWEEN '$today' AND '$end_date'
                  AND status IN ('pending', 'disetujui')
                  ORDER BY tanggal ASC, jam_mulai ASC";
$booking_list = fetch_all(query($query_booking));

include 'includes/header.php';
?>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>index.php">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>fasilitas.php">Fasilitas</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($fasilitas['nama']); ?></li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- Detail Fasilitas -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h2><?php echo htmlspecialchars($fasilitas['nama']); ?></h2>
                        <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($fasilitas['jenis']); ?></span>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-geo-alt text-primary"></i> 
                                <strong>Lokasi:</strong> <?php echo htmlspecialchars($fasilitas['lokasi']); ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="bi bi-people text-primary"></i> 
                                <strong>Kapasitas:</strong> <?php echo $fasilitas['kapasitas']; ?> orang
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5>Deskripsi</h5>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($fasilitas['deskripsi'])); ?></p>
                    
                    <?php if (is_logged_in() && !is_admin()): ?>
                    <div class="d-grid mt-4">
                        <a href="booking_form.php?fasilitas_id=<?php echo $fasilitas['id']; ?>" 
                           class="btn btn-primary btn-lg">
                            <i class="bi bi-calendar-plus"></i> Booking Fasilitas Ini
                        </a>
                    </div>
                    <?php elseif (!is_logged_in()): ?>
                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle"></i> 
                        Silakan <a href="<?php echo BASE_URL; ?>login.php">login</a> untuk melakukan booking
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Jadwal Booking -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Jadwal Booking</h5>
                </div>
                <div class="card-body">
                    <p class="small text-muted">Jadwal booking 7 hari ke depan</p>
                    
                    <?php if (count($booking_list) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php 
                            $current_date = '';
                            foreach ($booking_list as $booking): 
                                if ($current_date !== $booking['tanggal']) {
                                    $current_date = $booking['tanggal'];
                                    echo '<div class="mt-3 mb-2"><strong>' . format_tanggal($booking['tanggal']) . '</strong></div>';
                                }
                                
                                $status_class = [
                                    'pending' => 'warning',
                                    'disetujui' => 'success',
                                    'ditolak' => 'danger',
                                    'selesai' => 'secondary'
                                ];
                                $class = isset($status_class[$booking['status']]) ? $status_class[$booking['status']] : 'secondary';
                            ?>
                            <div class="list-group-item px-0 py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-clock"></i> 
                                        <?php echo format_waktu($booking['jam_mulai']); ?> - 
                                        <?php echo format_waktu($booking['jam_selesai']); ?>
                                    </div>
                                    <span class="badge bg-<?php echo $class; ?> small">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Tidak ada booking dalam 7 hari ke depan
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>


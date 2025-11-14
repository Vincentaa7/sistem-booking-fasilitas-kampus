<?php
/**
 * Halaman Daftar Fasilitas
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

$page_title = 'Daftar Fasilitas';

// Filter
$jenis_filter = isset($_GET['jenis']) ? escape($_GET['jenis']) : '';
$search = isset($_GET['search']) ? escape($_GET['search']) : '';

// Query fasilitas
$query = "SELECT * FROM fasilitas WHERE status = 'aktif'";

if (!empty($jenis_filter)) {
    $query .= " AND jenis = '$jenis_filter'";
}

if (!empty($search)) {
    $query .= " AND (nama LIKE '%$search%' OR lokasi LIKE '%$search%' OR deskripsi LIKE '%$search%')";
}

$query .= " ORDER BY nama ASC";
$fasilitas_list = fetch_all(query($query));

// Ambil daftar jenis fasilitas untuk filter
$jenis_list = fetch_all(query("SELECT DISTINCT jenis FROM fasilitas WHERE status = 'aktif' ORDER BY jenis"));

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="bi bi-grid"></i> Daftar Fasilitas Kampus</h2>
            <p class="text-muted">Temukan dan booking fasilitas yang Anda butuhkan</p>
        </div>
    </div>
    
    <!-- Filter dan Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Cari Fasilitas</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           placeholder="Nama, lokasi, atau deskripsi..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <label for="jenis" class="form-label">Jenis Fasilitas</label>
                    <select class="form-select" id="jenis" name="jenis">
                        <option value="">Semua Jenis</option>
                        <?php foreach ($jenis_list as $jenis): ?>
                        <option value="<?php echo htmlspecialchars($jenis['jenis']); ?>" 
                                <?php echo ($jenis_filter === $jenis['jenis']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($jenis['jenis']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="fasilitas.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Hasil -->
    <div class="mb-3">
        <p class="text-muted">Ditemukan <strong><?php echo count($fasilitas_list); ?></strong> fasilitas</p>
    </div>
    
    <!-- Daftar Fasilitas -->
    <div class="row">
        <?php if (count($fasilitas_list) > 0): ?>
            <?php foreach ($fasilitas_list as $fasilitas): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title"><?php echo htmlspecialchars($fasilitas['nama']); ?></h5>
                            <span class="badge bg-primary"><?php echo htmlspecialchars($fasilitas['jenis']); ?></span>
                        </div>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($fasilitas['lokasi']); ?>
                        </p>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-people"></i> Kapasitas: <?php echo $fasilitas['kapasitas']; ?> orang
                        </p>
                        <p class="card-text small text-muted">
                            <?php echo htmlspecialchars(substr($fasilitas['deskripsi'], 0, 100)); ?>
                            <?php echo strlen($fasilitas['deskripsi']) > 100 ? '...' : ''; ?>
                        </p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <div class="d-grid gap-2">
                            <a href="fasilitas_detail.php?id=<?php echo $fasilitas['id']; ?>" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                            <?php if (is_logged_in() && !is_admin()): ?>
                            <a href="booking_form.php?fasilitas_id=<?php echo $fasilitas['id']; ?>" 
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-calendar-plus"></i> Booking Sekarang
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> Tidak ada fasilitas yang ditemukan
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>


<?php
/**
 * Halaman Beranda
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

$page_title = 'Beranda';

// Ambil statistik
$total_fasilitas = num_rows(query("SELECT id FROM fasilitas WHERE status = 'aktif'"));
$total_booking = num_rows(query("SELECT id FROM booking"));

// Ambil fasilitas terbaru (6 fasilitas)
$query_fasilitas = "SELECT * FROM fasilitas WHERE status = 'aktif' ORDER BY id DESC LIMIT 6";
$fasilitas_list = fetch_all(query($query_fasilitas));

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 fw-bold">Sistem Booking Fasilitas Kampus</h1>
                <p class="lead"><?php echo INSTITUTION; ?></p>
                <p class="mb-4">
                    Pesan fasilitas kampus dengan mudah dan cepat. Cek ketersediaan, ajukan booking, 
                    dan kelola pemesanan Anda secara online.
                </p>
                <?php if (!is_logged_in()): ?>
                <div>
                    <a href="register.php" class="btn btn-light btn-lg me-2">
                        <i class="bi bi-person-plus"></i> Daftar Sekarang
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </div>
                <?php else: ?>
                <div>
                    <a href="booking_form.php" class="btn btn-light btn-lg">
                        <i class="bi bi-calendar-plus"></i> Booking Sekarang
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-md-4 text-center">
                <img src="assets/images/logo-stikom.png" alt="Logo STIKOM Bali" style="height: 250px; opacity: 0.9;">
            </div>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-grid text-primary" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $total_fasilitas; ?></h3>
                    <p class="text-muted mb-0">Fasilitas Tersedia</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-calendar-check text-success" style="font-size: 3rem;"></i>
                    <h3 class="mt-3"><?php echo $total_booking; ?></h3>
                    <p class="text-muted mb-0">Total Booking</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-clock-history text-warning" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">24/7</h3>
                    <p class="text-muted mb-0">Akses Online</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fasilitas Tersedia -->
<div class="container my-5">
    <div class="text-center mb-4">
        <h2>Fasilitas Tersedia</h2>
        <p class="text-muted">Berbagai fasilitas kampus yang dapat Anda booking</p>
    </div>
    
    <div class="row">
        <?php foreach ($fasilitas_list as $fasilitas): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title"><?php echo htmlspecialchars($fasilitas['nama']); ?></h5>
                        <span class="badge bg-primary"><?php echo htmlspecialchars($fasilitas['jenis']); ?></span>
                    </div>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($fasilitas['lokasi']); ?>
                    </p>
                    <p class="text-muted small mb-2">
                        <i class="bi bi-people"></i> Kapasitas: <?php echo $fasilitas['kapasitas']; ?> orang
                    </p>
                    <p class="card-text small">
                        <?php echo htmlspecialchars(substr($fasilitas['deskripsi'], 0, 100)); ?>...
                    </p>
                    <a href="fasilitas_detail.php?id=<?php echo $fasilitas['id']; ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-4">
        <a href="fasilitas.php" class="btn btn-primary">
            <i class="bi bi-grid"></i> Lihat Semua Fasilitas
        </a>
    </div>
</div>

<!-- Cara Booking -->
<div class="bg-light py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2>Cara Booking Fasilitas</h2>
            <p class="text-muted">Mudah dan cepat dalam 4 langkah</p>
        </div>
        
        <div class="row">
            <div class="col-md-3 text-center mb-3">
                <div class="bg-white p-4 rounded shadow-sm h-100">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <h3 class="mb-0">1</h3>
                    </div>
                    <h5>Login/Daftar</h5>
                    <p class="small text-muted">Buat akun atau login ke sistem</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="bg-white p-4 rounded shadow-sm h-100">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <h3 class="mb-0">2</h3>
                    </div>
                    <h5>Pilih Fasilitas</h5>
                    <p class="small text-muted">Cari dan pilih fasilitas yang diinginkan</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="bg-white p-4 rounded shadow-sm h-100">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <h3 class="mb-0">3</h3>
                    </div>
                    <h5>Isi Form Booking</h5>
                    <p class="small text-muted">Tentukan tanggal, waktu, dan keperluan</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-3">
                <div class="bg-white p-4 rounded shadow-sm h-100">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <h3 class="mb-0">4</h3>
                    </div>
                    <h5>Tunggu Persetujuan</h5>
                    <p class="small text-muted">Admin akan memproses permohonan Anda</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>


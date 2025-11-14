<?php
/**
 * Halaman Laporan - Admin
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once '../config/config.php';
require_admin();

$page_title = 'Laporan';

// Filter periode
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : date('n');
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// Laporan per fasilitas
$query_fasilitas = "SELECT f.id, f.nama, f.jenis,
                    COUNT(CASE WHEN b.status = 'disetujui' THEN 1 END) as total_disetujui,
                    COUNT(CASE WHEN b.status = 'ditolak' THEN 1 END) as total_ditolak,
                    COUNT(CASE WHEN b.status = 'selesai' THEN 1 END) as total_selesai,
                    COUNT(b.id) as total_booking
                    FROM fasilitas f
                    LEFT JOIN booking b ON f.id = b.fasilitas_id 
                        AND MONTH(b.tanggal) = $bulan 
                        AND YEAR(b.tanggal) = $tahun
                    GROUP BY f.id
                    ORDER BY total_booking DESC";
$laporan_fasilitas = fetch_all(query($query_fasilitas));

// Laporan per status
$query_status = "SELECT status, COUNT(*) as total 
                 FROM booking 
                 WHERE MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun
                 GROUP BY status";
$laporan_status = fetch_all(query($query_status));

// Total booking per bulan
$total_booking_bulan = num_rows(query("SELECT id FROM booking WHERE MONTH(tanggal) = $bulan AND YEAR(tanggal) = $tahun"));

// Fasilitas paling banyak dibooking
$query_top = "SELECT f.nama, COUNT(b.id) as total 
              FROM booking b
              JOIN fasilitas f ON b.fasilitas_id = f.id
              WHERE MONTH(b.tanggal) = $bulan AND YEAR(b.tanggal) = $tahun
              GROUP BY f.id
              ORDER BY total DESC
              LIMIT 5";
$top_fasilitas = fetch_all(query($query_top));

include 'includes/header.php';

$nama_bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
?>

<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-file-earmark-text"></i> Laporan Penggunaan Fasilitas</h2>
        </div>
        <div class="col-md-6 text-end">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer"></i> Cetak Laporan
            </button>
        </div>
    </div>
    
    <!-- Filter Periode -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label for="bulan" class="form-label">Bulan</label>
                    <select class="form-select" name="bulan" id="bulan">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $bulan == $i ? 'selected' : ''; ?>>
                            <?php echo $nama_bulan[$i]; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="tahun" class="form-label">Tahun</label>
                    <select class="form-select" name="tahun" id="tahun">
                        <?php for ($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                        <option value="<?php echo $i; ?>" <?php echo $tahun == $i ? 'selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="alert alert-info">
        <strong>Periode Laporan:</strong> <?php echo $nama_bulan[$bulan] . ' ' . $tahun; ?>
    </div>
    
    <!-- Ringkasan -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h3 class="text-primary"><?php echo $total_booking_bulan; ?></h3>
                    <p class="mb-0 small">Total Booking</p>
                </div>
            </div>
        </div>
        <?php foreach ($laporan_status as $status): 
            $status_info = [
                'pending' => ['class' => 'warning', 'label' => 'Pending'],
                'disetujui' => ['class' => 'success', 'label' => 'Disetujui'],
                'ditolak' => ['class' => 'danger', 'label' => 'Ditolak'],
                'selesai' => ['class' => 'secondary', 'label' => 'Selesai']
            ];
            $info = isset($status_info[$status['status']]) ? $status_info[$status['status']] : ['class' => 'secondary', 'label' => ucfirst($status['status'])];
        ?>
        <div class="col-md-3">
            <div class="card border-<?php echo $info['class']; ?>">
                <div class="card-body text-center">
                    <h3 class="text-<?php echo $info['class']; ?>"><?php echo $status['total']; ?></h3>
                    <p class="mb-0 small"><?php echo $info['label']; ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Top 5 Fasilitas -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-trophy"></i> Top 5 Fasilitas Terbanyak Dibooking</h5>
                </div>
                <div class="card-body">
                    <?php if (count($top_fasilitas) > 0): ?>
                        <ol class="list-group list-group-numbered">
                            <?php foreach ($top_fasilitas as $top): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="ms-2 me-auto">
                                    <?php echo htmlspecialchars($top['nama']); ?>
                                </div>
                                <span class="badge bg-primary rounded-pill"><?php echo $top['total']; ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">Tidak ada data</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Laporan Detail per Fasilitas -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-table"></i> Laporan Detail per Fasilitas</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Fasilitas</th>
                            <th>Jenis</th>
                            <th>Disetujui</th>
                            <th>Ditolak</th>
                            <th>Selesai</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($laporan_fasilitas) > 0): ?>
                            <?php $no = 1; foreach ($laporan_fasilitas as $lap): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($lap['nama']); ?></td>
                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($lap['jenis']); ?></span></td>
                                <td class="text-center"><?php echo $lap['total_disetujui']; ?></td>
                                <td class="text-center"><?php echo $lap['total_ditolak']; ?></td>
                                <td class="text-center"><?php echo $lap['total_selesai']; ?></td>
                                <td class="text-center"><strong><?php echo $lap['total_booking']; ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada data</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style media="print">
    .navbar, .btn, .card-header { display: none !important; }
    .card { border: 1px solid #000 !important; }
</style>

<?php include 'includes/footer.php'; ?>


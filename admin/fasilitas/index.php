<?php
/**
 * Halaman Daftar Fasilitas - Admin
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once '../../config/config.php';
require_admin();

$page_title = 'Kelola Fasilitas';

// Hapus fasilitas
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Cek apakah ada booking aktif
    $check = query("SELECT id FROM booking WHERE fasilitas_id = $id AND status IN ('pending', 'disetujui')");
    
    if (num_rows($check) > 0) {
        set_flash('error', 'Tidak dapat menghapus fasilitas yang memiliki booking aktif');
    } else {
        if (query("DELETE FROM fasilitas WHERE id = $id")) {
            set_flash('success', 'Fasilitas berhasil dihapus');
        } else {
            set_flash('error', 'Gagal menghapus fasilitas');
        }
    }
    redirect(BASE_URL . 'admin/fasilitas/index.php');
}

// Toggle status
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "UPDATE fasilitas SET status = IF(status = 'aktif', 'nonaktif', 'aktif') WHERE id = $id";
    
    if (query($query)) {
        set_flash('success', 'Status fasilitas berhasil diubah');
    } else {
        set_flash('error', 'Gagal mengubah status fasilitas');
    }
    redirect(BASE_URL . 'admin/fasilitas/index.php');
}

// Filter
$status_filter = isset($_GET['status']) ? escape($_GET['status']) : '';
$jenis_filter = isset($_GET['jenis']) ? escape($_GET['jenis']) : '';

// Query fasilitas
$query = "SELECT * FROM fasilitas WHERE 1=1";

if (!empty($status_filter)) {
    $query .= " AND status = '$status_filter'";
}

if (!empty($jenis_filter)) {
    $query .= " AND jenis = '$jenis_filter'";
}

$query .= " ORDER BY nama ASC";
$fasilitas_list = fetch_all(query($query));

// Ambil daftar jenis
$jenis_list = fetch_all(query("SELECT DISTINCT jenis FROM fasilitas ORDER BY jenis"));

include '../includes/header.php';
?>

<div class="container-fluid my-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-grid"></i> Kelola Fasilitas</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="tambah.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Fasilitas
            </a>
        </div>
    </div>
    
    <?php echo get_flash(); ?>
    
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="aktif" <?php echo $status_filter === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?php echo $status_filter === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="jenis">
                        <option value="">Semua Jenis</option>
                        <?php foreach ($jenis_list as $jenis): ?>
                        <option value="<?php echo htmlspecialchars($jenis['jenis']); ?>" 
                                <?php echo $jenis_filter === $jenis['jenis'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($jenis['jenis']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Tabel Fasilitas -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Fasilitas</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($fasilitas_list) > 0): ?>
                            <?php $no = 1; foreach ($fasilitas_list as $fasilitas): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong><?php echo htmlspecialchars($fasilitas['nama']); ?></strong></td>
                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($fasilitas['jenis']); ?></span></td>
                                <td><?php echo htmlspecialchars($fasilitas['lokasi']); ?></td>
                                <td><?php echo $fasilitas['kapasitas']; ?> orang</td>
                                <td>
                                    <?php if ($fasilitas['status'] === 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="edit.php?id=<?php echo $fasilitas['id']; ?>" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?action=toggle&id=<?php echo $fasilitas['id']; ?>" 
                                           class="btn btn-info" title="Toggle Status"
                                           onclick="return confirm('Ubah status fasilitas ini?')">
                                            <i class="bi bi-toggle-on"></i>
                                        </a>
                                        <a href="?action=delete&id=<?php echo $fasilitas['id']; ?>" 
                                           class="btn btn-danger" title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada data fasilitas</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


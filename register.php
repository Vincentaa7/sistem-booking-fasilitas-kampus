<?php
/**
 * Halaman Registrasi
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

// Jika sudah login, redirect
if (is_logged_in()) {
    redirect(BASE_URL . 'index.php');
}

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = escape($_POST['nama']);
    $email = escape($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $no_hp = escape($_POST['no_hp']);
    
    // Validasi input
    if (empty($nama) || empty($email) || empty($password) || empty($password_confirm)) {
        set_flash('error', 'Semua field harus diisi');
    } elseif ($password !== $password_confirm) {
        set_flash('error', 'Konfirmasi password tidak cocok');
    } elseif (strlen($password) < 6) {
        set_flash('error', 'Password minimal 6 karakter');
    } else {
        // Cek apakah email sudah terdaftar
        $query = "SELECT id FROM users WHERE email = '$email'";
        $result = query($query);
        
        if (num_rows($result) > 0) {
            set_flash('error', 'Email sudah terdaftar');
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user baru
            $query = "INSERT INTO users (nama, email, password, role, no_hp) 
                      VALUES ('$nama', '$email', '$password_hash', 'user', '$no_hp')";
            
            if (query($query)) {
                set_flash('success', 'Registrasi berhasil! Silakan login');
                redirect(BASE_URL . 'login.php');
            } else {
                set_flash('error', 'Registrasi gagal. Silakan coba lagi');
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <img src="assets/images/logo-stikom.png" alt="Logo STIKOM Bali" height="80" class="mb-3">
                            <h3 class="mt-2">Registrasi Akun</h3>
                            <p class="text-muted"><?php echo INSTITUTION; ?></p>
                        </div>
                        
                        <?php echo get_flash(); ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       placeholder="Masukkan nama lengkap" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       placeholder="nama@student.stikom-bali.ac.id" required>
                                <small class="text-muted">Gunakan email institusi</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">No. HP</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" 
                                       placeholder="08xxxxxxxxxx">
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Minimal 6 karakter" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                                       placeholder="Ulangi password" required>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-person-check"></i> Daftar
                                </button>
                            </div>
                            
                            <div class="text-center">
                                <p class="mb-0">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <a href="index.php" class="text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


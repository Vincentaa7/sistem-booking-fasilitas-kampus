<?php
/**
 * Halaman Login
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

// Jika sudah login, redirect ke halaman sesuai role
if (is_logged_in()) {
    if (is_admin()) {
        redirect(BASE_URL . 'admin/index.php');
    } else {
        redirect(BASE_URL . 'index.php');
    }
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = escape($_POST['email']);
    $password = $_POST['password'];
    
    // Validasi input
    if (empty($email) || empty($password)) {
        set_flash('error', 'Email dan password harus diisi');
    } else {
        // Cek user di database
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = query($query);
        
        if (num_rows($result) === 1) {
            $user = fetch_assoc($result);
            
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                // Log aktivitas
                $user_id = $user['id'];
                $aksi = 'Login';
                $detail = 'User berhasil login ke sistem';
                query("INSERT INTO log_aktivitas (user_id, aksi, detail) VALUES ($user_id, '$aksi', '$detail')");
                
                set_flash('success', 'Selamat datang, ' . $user['nama']);
                
                // Redirect sesuai role
                if ($user['role'] === 'admin') {
                    redirect(BASE_URL . 'admin/index.php');
                } else {
                    redirect(BASE_URL . 'index.php');
                }
            } else {
                set_flash('error', 'Password salah');
            }
        } else {
            set_flash('error', 'Email tidak terdaftar');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <img src="assets/images/logo-stikom.png" alt="Logo STIKOM Bali" height="80" class="mb-3">
                            <h3 class="mt-2"><?php echo APP_NAME_SHORT; ?></h3>
                            <p class="text-muted"><?php echo INSTITUTION; ?></p>
                        </div>
                        
                        <?php echo get_flash(); ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="nama@stikom-bali.ac.id" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" 
                                           placeholder="Masukkan password" required>
                                </div>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </button>
                            </div>
                            
                            <div class="text-center">
                                <p class="mb-0">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <small class="text-muted">
                                <strong>Akun Demo:</strong><br>
                                Admin: admin@stikom-bali.ac.id / password<br>
                                User: surya@student.stikom-bali.ac.id / password
                            </small>
                        </div>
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


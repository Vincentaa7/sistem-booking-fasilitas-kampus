<?php
/**
 * Konfigurasi Umum Aplikasi
 * Sistem Informasi Booking Fasilitas Kampus
 * ITB STIKOM Bali
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi aplikasi
define('APP_NAME', 'Sistem Booking Fasilitas Kampus');
define('APP_NAME_SHORT', 'Booking Fasilitas');
define('INSTITUTION', 'ITB STIKOM Bali');
define('BASE_URL', 'http://localhost/sistem-booking-fasilitas-kampus/');

// Konfigurasi timezone
date_default_timezone_set('Asia/Makassar');

// Include database
require_once __DIR__ . '/database.php';

/**
 * Fungsi untuk redirect ke halaman lain
 * @param string $url URL tujuan
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Fungsi untuk set flash message
 * @param string $type Tipe pesan (success, error, warning, info)
 * @param string $message Isi pesan
 */
function set_flash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

/**
 * Fungsi untuk menampilkan flash message
 * @return string HTML flash message
 */
function get_flash() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'];
        $message = $_SESSION['flash_message'];
        
        // Hapus flash message dari session
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        
        // Mapping tipe ke Bootstrap alert class
        $alert_class = [
            'success' => 'alert-success',
            'error' => 'alert-danger',
            'warning' => 'alert-warning',
            'info' => 'alert-info'
        ];
        
        $class = isset($alert_class[$type]) ? $alert_class[$type] : 'alert-info';
        
        return '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">
                    ' . htmlspecialchars($message) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
    }
    return '';
}

/**
 * Fungsi untuk cek apakah user sudah login
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Fungsi untuk cek apakah user adalah admin
 * @return bool
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Fungsi untuk require login
 */
function require_login() {
    if (!is_logged_in()) {
        set_flash('error', 'Silakan login terlebih dahulu');
        redirect(BASE_URL . 'login.php');
    }
}

/**
 * Fungsi untuk require admin
 */
function require_admin() {
    require_login();
    if (!is_admin()) {
        set_flash('error', 'Akses ditolak. Anda bukan admin');
        redirect(BASE_URL . 'index.php');
    }
}

/**
 * Fungsi untuk format tanggal Indonesia
 * @param string $date Tanggal (format Y-m-d)
 * @return string
 */
function format_tanggal($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $split = explode('-', $date);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

/**
 * Fungsi untuk format waktu
 * @param string $time Waktu (format H:i:s)
 * @return string
 */
function format_waktu($time) {
    return substr($time, 0, 5); // Ambil HH:MM saja
}

/**
 * Fungsi untuk generate kode booking
 * @return string
 */
function generate_kode_booking() {
    $year = date('Y');
    $query = "SELECT kode_booking FROM booking WHERE kode_booking LIKE 'BKF-$year-%' ORDER BY id DESC LIMIT 1";
    $result = query($query);
    
    if (num_rows($result) > 0) {
        $row = fetch_assoc($result);
        $last_code = $row['kode_booking'];
        $last_number = (int)substr($last_code, -3);
        $new_number = $last_number + 1;
    } else {
        $new_number = 1;
    }
    
    return 'BKF-' . $year . '-' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
}
?>


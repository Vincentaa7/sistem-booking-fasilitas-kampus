<?php
/**
 * Halaman Logout
 * Sistem Informasi Booking Fasilitas Kampus
 */

require_once 'config/config.php';

// Log aktivitas sebelum logout
if (is_logged_in()) {
    $user_id = $_SESSION['user_id'];
    $aksi = 'Logout';
    $detail = 'User keluar dari sistem';
    query("INSERT INTO log_aktivitas (user_id, aksi, detail) VALUES ($user_id, '$aksi', '$detail')");
}

// Hapus semua session
session_destroy();

// Redirect ke halaman login
set_flash('success', 'Anda telah logout');
redirect(BASE_URL . 'login.php');
?>


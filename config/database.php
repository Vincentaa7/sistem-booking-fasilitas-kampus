<?php
/**
 * Konfigurasi Database
 * Sistem Informasi Booking Fasilitas Kampus
 * ITB STIKOM Bali
 */

// Load .env file
$env_file = __DIR__ . '/../.env';
$env = [];

if (file_exists($env_file)) {
    $env_content = file_get_contents($env_file);
    $lines = explode("\n", $env_content);
    
    foreach ($lines as $line) {
        $line = trim($line);
        // Skip empty lines dan comments
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $env[trim($key)] = trim($value);
        }
    }
}

// Konfigurasi database dari .env dengan default fallback
define('DB_HOST', isset($env['DB_HOST']) ? $env['DB_HOST'] : 'localhost');
define('DB_USER', isset($env['DB_USER']) ? $env['DB_USER'] : 'root');
define('DB_PASS', isset($env['DB_PASS']) ? $env['DB_PASS'] : '');
define('DB_NAME', isset($env['DB_NAME']) ? $env['DB_NAME'] : 'booking_fasilitas');

// Koneksi ke database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke utf8mb4
mysqli_set_charset($conn, "utf8mb4");

/**
 * Fungsi untuk menjalankan query dan mengembalikan hasil
 * @param string $query Query SQL
 * @return mysqli_result|bool
 */
function query($query) {
    global $conn;
    return mysqli_query($conn, $query);
}

/**
 * Fungsi untuk escape string (mencegah SQL injection)
 * @param string $string String yang akan di-escape
 * @return string
 */
function escape($string) {
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}

/**
 * Fungsi untuk mendapatkan satu baris hasil query
 * @param mysqli_result $result Hasil query
 * @return array|null
 */
function fetch_assoc($result) {
    return mysqli_fetch_assoc($result);
}

/**
 * Fungsi untuk mendapatkan semua baris hasil query
 * @param mysqli_result $result Hasil query
 * @return array
 */
function fetch_all($result) {
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

/**
 * Fungsi untuk mendapatkan jumlah baris hasil query
 * @param mysqli_result $result Hasil query
 * @return int
 */
function num_rows($result) {
    return mysqli_num_rows($result);
}

/**
 * Fungsi untuk mendapatkan ID terakhir yang di-insert
 * @return int
 */
function insert_id() {
    global $conn;
    return mysqli_insert_id($conn);
}

/**
 * Fungsi untuk mendapatkan jumlah baris yang terpengaruh
 * @return int
 */
function affected_rows() {
    global $conn;
    return mysqli_affected_rows($conn);
}
?>


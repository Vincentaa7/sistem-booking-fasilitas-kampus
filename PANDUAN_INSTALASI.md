# 📖 Panduan Instalasi Lengkap

## Sistem Informasi Booking Fasilitas Kampus

---

## 🎯 Persiapan

### Yang Anda Butuhkan:

1. **XAMPP** - Download dari [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. **Web Browser** - Chrome, Firefox, atau Edge
3. **Text Editor** - VS Code (recommended), Sublime Text, atau Notepad++
4. **File Proyek** - Download atau clone repository ini

---

## 📥 Langkah 1: Install XAMPP

1. Download XAMPP sesuai sistem operasi Anda (Windows/Mac/Linux)
2. Jalankan installer XAMPP
3. Pilih komponen yang akan diinstall (minimal: Apache, MySQL, PHP, phpMyAdmin)
4. Pilih lokasi instalasi (default: `C:\xampp`)
5. Klik "Next" hingga selesai
6. Setelah selesai, jalankan XAMPP Control Panel

---

## 📂 Langkah 2: Persiapkan File Proyek

### Opsi A: Download ZIP

1. Download file ZIP proyek ini
2. Extract file ZIP
3. Copy folder `Sistem_Booking` ke `C:\xampp\htdocs\`

### Opsi B: Clone dengan Git

```bash
cd C:\xampp\htdocs
git clone <repository-url> Sistem_Booking
```

**Hasil:** Anda akan memiliki folder `C:\xampp\htdocs\Sistem_Booking`

---

## 🗄️ Langkah 3: Setup Database

### 3.1 Start Apache dan MySQL

1. Buka **XAMPP Control Panel**
2. Klik tombol **Start** pada **Apache**
3. Klik tombol **Start** pada **MySQL**
4. Tunggu hingga kedua service berwarna hijau

### 3.2 Akses phpMyAdmin

1. Buka browser
2. Ketik di address bar: `http://localhost/phpmyadmin`
3. Tekan Enter

### 3.3 Buat Database

1. Di phpMyAdmin, klik tab **"Databases"** atau **"Basis Data"**
2. Di kolom "Create database", ketik: `booking_fasilitas`
3. Pilih Collation: `utf8mb4_general_ci`
4. Klik tombol **"Create"** atau **"Buat"**

### 3.4 Import File SQL

1. Klik nama database `booking_fasilitas` di sidebar kiri
2. Klik tab **"Import"**
3. Klik tombol **"Choose File"** atau **"Pilih File"**
4. Cari dan pilih file: `C:\xampp\htdocs\Sistem_Booking\database\booking_fasilitas.sql`
5. Scroll ke bawah, klik tombol **"Go"** atau **"Kirim"**
6. Tunggu hingga muncul pesan sukses

### 3.5 Verifikasi Database

1. Klik database `booking_fasilitas` di sidebar
2. Pastikan ada 4 tabel:
   - `users`
   - `fasilitas`
   - `booking`
   - `log_aktivitas`

---

## ⚙️ Langkah 4: Konfigurasi (Opsional)

File konfigurasi sudah siap pakai dengan setting default XAMPP. Jika Anda menggunakan setting berbeda, edit file `config/database.php`:

```php
define('DB_HOST', 'localhost');     // Host database
define('DB_USER', 'root');          // Username MySQL
define('DB_PASS', '');              // Password MySQL (kosong untuk default XAMPP)
define('DB_NAME', 'booking_fasilitas'); // Nama database
```

---

## 🚀 Langkah 5: Jalankan Aplikasi

1. Pastikan Apache dan MySQL di XAMPP masih running (hijau)
2. Buka browser
3. Ketik di address bar: `http://localhost/Sistem_Booking`
4. Tekan Enter
5. Anda akan melihat halaman beranda aplikasi

---

## 🔐 Langkah 6: Login

### Login sebagai Admin:

1. Klik tombol **"Login"** di navbar
2. Masukkan kredensial:
   - **Email:** `admin@stikom-bali.ac.id`
   - **Password:** `password`
3. Klik **"Login"**
4. Anda akan diarahkan ke Dashboard Admin

### Login sebagai User (Mahasiswa/Dosen):

1. Klik tombol **"Login"** di navbar
2. Masukkan kredensial:
   - **Email:** `surya@student.stikom-bali.ac.id`
   - **Password:** `password`
3. Klik **"Login"**
4. Anda akan diarahkan ke Halaman Beranda

### Atau Buat Akun Baru:

1. Klik tombol **"Daftar"** di navbar
2. Isi form registrasi
3. Klik **"Daftar"**
4. Login dengan akun yang baru dibuat

---

## ✅ Verifikasi Instalasi

### Cek Halaman User:

- ✅ Halaman beranda tampil dengan baik
- ✅ Menu navigasi berfungsi
- ✅ Daftar fasilitas muncul
- ✅ Login/Register berfungsi

### Cek Halaman Admin:

- ✅ Dashboard admin tampil dengan statistik
- ✅ Menu Fasilitas bisa diakses
- ✅ Menu Booking bisa diakses
- ✅ Menu Laporan bisa diakses

---

## 🐛 Troubleshooting

### Problem: "Database connection failed"

**Solusi:**

1. Pastikan MySQL di XAMPP sudah running (hijau)
2. Cek konfigurasi di `config/database.php`
3. Pastikan database `booking_fasilitas` sudah dibuat

### Problem: "Page not found" atau Error 404

**Solusi:**

1. Pastikan Apache di XAMPP sudah running
2. Cek path URL: `http://localhost/Sistem_Booking` (sesuaikan dengan nama folder)
3. Pastikan file ada di `C:\xampp\htdocs\Sistem_Booking`

### Problem: "Access denied for user 'root'@'localhost'"

**Solusi:**

1. Buka phpMyAdmin
2. Klik tab "User accounts"
3. Edit user 'root'@'localhost'
4. Set password atau kosongkan password
5. Update file `config/database.php` sesuai password

### Problem: Port 80 atau 3306 sudah digunakan

**Solusi:**

1. Buka XAMPP Control Panel
2. Klik "Config" pada Apache atau MySQL
3. Ubah port yang digunakan
4. Restart service

### Problem: CSS/JavaScript tidak load

**Solusi:**

1. Cek path di `config/config.php`
2. Pastikan `BASE_URL` sesuai: `http://localhost/Sistem_Booking/`
3. Clear browser cache (Ctrl + Shift + Delete)

---

## 📞 Bantuan Lebih Lanjut

Jika masih mengalami masalah:

1. Cek error log di `C:\xampp\apache\logs\error.log`
2. Cek error log PHP di `C:\xampp\php\logs\php_error_log`
3. Buat issue di repository GitHub
4. Hubungi pengembang

---

## 🎓 Tips untuk Presentasi PBL

1. **Persiapkan Demo:**

   - Buat beberapa data booking contoh
   - Siapkan skenario demo yang jelas
   - Test semua fitur sebelum presentasi

2. **Dokumentasi:**

   - Screenshot setiap halaman
   - Buat diagram alur sistem
   - Siapkan penjelasan ERD dan use case

3. **Penjelasan Kode:**
   - Pahami struktur folder
   - Pahami alur autentikasi
   - Pahami query database yang digunakan

---

**Selamat! Instalasi selesai. Sistem siap digunakan! 🎉**

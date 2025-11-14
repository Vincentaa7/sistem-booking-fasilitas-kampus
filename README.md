# Sistem Informasi Booking Fasilitas Kampus

![PHP](https://img.shields.io/badge/PHP-7.4+-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)
![License](https://img.shields.io/badge/License-MIT-green)

## 📋 Deskripsi

**Sistem Informasi Booking Fasilitas Kampus** adalah aplikasi web berbasis PHP Native yang dirancang untuk memudahkan mahasiswa dan dosen dalam melakukan pemesanan fasilitas kampus seperti ruang kelas, laboratorium, aula, dan ruang rapat secara online. Sistem ini juga membantu admin dalam mengelola fasilitas dan menyetujui permohonan booking.

**Studi Kasus:** ITB STIKOM Bali

### ✨ Fitur Utama

#### Untuk User (Mahasiswa/Dosen):

- ✅ Registrasi dan login akun
- ✅ Melihat daftar fasilitas kampus
- ✅ Melihat detail fasilitas dan jadwal ketersediaan
- ✅ Mengajukan booking fasilitas dengan memilih tanggal dan waktu
- ✅ Melihat status booking (pending, disetujui, ditolak, selesai)
- ✅ Filter dan pencarian fasilitas

#### Untuk Admin:

- ✅ Dashboard dengan statistik lengkap
- ✅ Kelola data fasilitas (CRUD)
- ✅ Kelola permohonan booking (approve/reject)
- ✅ Melihat laporan penggunaan fasilitas per periode
- ✅ Menandai booking sebagai selesai

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP Native (tanpa framework)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **Server:** XAMPP (Apache + MySQL)

## 📦 Struktur Proyek

```
Sistem_Booking/
├── admin/                      # Halaman admin
│   ├── booking/               # Manajemen booking
│   ├── fasilitas/             # Manajemen fasilitas
│   ├── includes/              # Header & footer admin
│   ├── index.php              # Dashboard admin
│   └── laporan.php            # Laporan
├── assets/                     # Asset statis
│   ├── css/                   # File CSS
│   └── js/                    # File JavaScript
├── config/                     # Konfigurasi
│   ├── config.php             # Konfigurasi umum
│   └── database.php           # Koneksi database
├── database/                   # File SQL
│   └── booking_fasilitas.sql  # Database schema
├── includes/                   # Komponen umum
│   ├── header.php             # Header user
│   └── footer.php             # Footer user
├── index.php                   # Halaman beranda
├── fasilitas.php              # Daftar fasilitas
├── fasilitas_detail.php       # Detail fasilitas
├── booking_form.php           # Form booking
├── my_booking.php             # Booking user
├── login.php                  # Halaman login
├── register.php               # Halaman registrasi
├── logout.php                 # Logout
└── README.md                  # Dokumentasi
```

## 🚀 Cara Instalasi

### Prasyarat

- XAMPP (PHP 7.4+ dan MySQL 5.7+)
- Web Browser (Chrome, Firefox, Edge, dll)
- Text Editor (VS Code, Sublime, dll)

### Langkah Instalasi

1. **Download dan Install XAMPP**

   - Download XAMPP dari [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Install XAMPP di komputer Anda

2. **Clone atau Download Proyek**

   ```bash
   cd C:\xampp\htdocs
   git clone <repository-url> Sistem_Booking
   ```

   Atau download ZIP dan extract ke `C:\xampp\htdocs\Sistem_Booking`

3. **Import Database**

   - Buka XAMPP Control Panel
   - Start Apache dan MySQL
   - Buka browser dan akses `http://localhost/phpmyadmin`
   - Buat database baru dengan nama `booking_fasilitas`
   - Import file `database/booking_fasilitas.sql`

4. **Konfigurasi Database** (Opsional)

   - Buka file `config/database.php`
   - Sesuaikan konfigurasi jika diperlukan:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'booking_fasilitas');
   ```

5. **Akses Aplikasi**
   - Buka browser
   - Akses `http://localhost/Sistem_Booking`

## 👤 Akun Demo

### Admin

- **Email:** admin@stikom-bali.ac.id
- **Password:** password

### User (Mahasiswa/Dosen)

- **Email:** surya@student.stikom-bali.ac.id
- **Password:** password

atau

- **Email:** ayu@student.stikom-bali.ac.id
- **Password:** password

## 📖 Cara Penggunaan

### Untuk User:

1. **Registrasi/Login**

   - Klik "Daftar" untuk membuat akun baru
   - Atau login dengan akun yang sudah ada

2. **Melihat Fasilitas**

   - Klik menu "Fasilitas" untuk melihat daftar fasilitas
   - Gunakan filter untuk mencari fasilitas tertentu
   - Klik "Lihat Detail" untuk informasi lengkap

3. **Booking Fasilitas**

   - Klik "Booking" di menu atau tombol "Booking Sekarang"
   - Pilih fasilitas, tanggal, dan waktu
   - Isi keperluan booking
   - Klik "Ajukan Booking"

4. **Cek Status Booking**
   - Klik menu "Booking Saya"
   - Lihat status permohonan (pending/disetujui/ditolak)

### Untuk Admin:

1. **Login sebagai Admin**

   - Login dengan akun admin

2. **Kelola Fasilitas**

   - Masuk ke menu "Fasilitas"
   - Tambah, edit, atau hapus fasilitas
   - Toggle status aktif/nonaktif

3. **Proses Booking**

   - Masuk ke menu "Booking"
   - Klik "Detail" pada booking yang ingin diproses
   - Setujui atau tolak permohonan
   - Tambahkan catatan jika diperlukan

4. **Lihat Laporan**
   - Masuk ke menu "Laporan"
   - Pilih periode (bulan dan tahun)
   - Lihat statistik dan detail penggunaan fasilitas
   - Klik "Cetak Laporan" untuk print

## 🗄️ Database Schema

### Tabel `users`

Menyimpan data pengguna (admin dan user)

### Tabel `fasilitas`

Menyimpan data fasilitas kampus

### Tabel `booking`

Menyimpan data pemesanan fasilitas

### Tabel `log_aktivitas`

Menyimpan log aktivitas pengguna (opsional)

Lihat detail schema di file `database/booking_fasilitas.sql`

## 🎯 Fitur Keamanan

- ✅ Password di-hash menggunakan `password_hash()` PHP
- ✅ Prepared statements untuk mencegah SQL Injection
- ✅ Session management untuk autentikasi
- ✅ Role-based access control (Admin & User)
- ✅ Input validation dan sanitization

## 📱 Responsive Design

Aplikasi ini menggunakan Bootstrap 5.3 yang membuat tampilan responsif dan dapat diakses dari berbagai perangkat (desktop, tablet, smartphone).

## 🤝 Kontribusi

Proyek ini dibuat untuk keperluan Project Based Learning (PBL) dan portofolio. Jika Anda ingin berkontribusi:

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

## 👨‍💻 Author

**Mahasiswa ITB STIKOM Bali**

- Project: Sistem Booking Fasilitas Kampus
- Tahun: 2025

## 📞 Kontak & Support

Jika ada pertanyaan atau masalah, silakan buat issue di repository ini.

---

⭐ **Jangan lupa beri star jika proyek ini bermanfaat!**

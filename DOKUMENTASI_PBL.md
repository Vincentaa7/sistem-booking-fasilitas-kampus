# 📚 Dokumentasi Project Based Learning (PBL)
## Sistem Informasi Booking Fasilitas Kampus

---

## 📌 BAB I - PENDAHULUAN

### 1.1 Latar Belakang

Fasilitas kampus seperti ruang kelas, laboratorium, aula, dan ruang rapat merupakan aset penting yang mendukung kegiatan akademik dan non-akademik di perguruan tinggi. Di ITB STIKOM Bali, pengelolaan peminjaman fasilitas masih dilakukan secara manual melalui buku tulis atau komunikasi pribadi (WhatsApp, email).

Cara manual ini menimbulkan beberapa masalah:
- **Data tercecer** - Catatan peminjaman tidak terpusat
- **Jadwal tidak terdokumentasi** - Sulit melacak riwayat penggunaan
- **Benturan jadwal (double booking)** - Fasilitas yang sama dibooking di waktu yang sama
- **Proses lambat** - Persetujuan memakan waktu lama
- **Tidak transparan** - Sulit mengecek ketersediaan fasilitas

Oleh karena itu, dibutuhkan **Sistem Informasi Booking Fasilitas Kampus** berbasis web yang dapat:
- Mengelola data fasilitas dan jadwal secara terpusat
- Menyediakan informasi transparan tentang ketersediaan fasilitas
- Memudahkan pengajuan peminjaman secara online
- Mempercepat proses persetujuan oleh admin

### 1.2 Rumusan Masalah

1. Bagaimana merancang sistem informasi booking fasilitas kampus berbasis web yang dapat mengelola data fasilitas dan jadwal penggunaannya secara terpusat?

2. Bagaimana mengimplementasikan fitur pengajuan booking fasilitas yang memungkinkan mahasiswa dan dosen melakukan pemesanan secara online?

3. Bagaimana menyajikan informasi ketersediaan fasilitas dan status permohonan booking secara jelas kepada pengguna dan admin?

### 1.3 Tujuan

1. Membangun sistem informasi booking fasilitas kampus berbasis web yang mampu mengelola data fasilitas dan jadwal penggunaannya secara terstruktur.

2. Mengimplementasikan fitur pengajuan booking fasilitas yang dapat digunakan oleh mahasiswa dan dosen untuk melakukan pemesanan secara online.

3. Menyediakan tampilan informasi ketersediaan fasilitas dan status permohonan booking yang mudah dipahami oleh pengguna dan admin.

### 1.4 Manfaat

**Bagi Kampus/Pengelola:**
- Mengurangi pencatatan manual
- Meminimalkan risiko data hilang
- Mengurangi benturan jadwal (double booking)
- Memudahkan monitoring penggunaan fasilitas
- Menyediakan data untuk pelaporan dan analisis

**Bagi Mahasiswa/Dosen:**
- Mempermudah pengecekan ketersediaan fasilitas
- Mempercepat proses pengajuan peminjaman
- Memberikan kepastian status permohonan
- Dapat diakses kapan saja dan dimana saja

**Bagi Pengembang (Mahasiswa):**
- Media penerapan ilmu pemrograman web
- Pemahaman analisis dan perancangan sistem
- Pengalaman mengembangkan aplikasi nyata
- Portofolio profesional untuk karir

### 1.5 Batasan Masalah

1. Sistem hanya mengelola fasilitas internal kampus (kelas, lab, aula, ruang rapat)
2. Tidak terintegrasi dengan sistem akademik lain (KRS, jadwal kuliah resmi)
3. Pembayaran (jika ada) hanya dicatat manual, tanpa payment gateway
4. Notifikasi ditampilkan di dalam sistem (dashboard/status booking)
5. Teknologi terbatas pada PHP + MySQL, fokus ke fungsionalitas utama

---

## 📊 BAB II - LANDASAN TEORI

### 2.1 Sistem Informasi

Sistem informasi adalah kombinasi dari teknologi informasi dan aktivitas orang yang menggunakan teknologi untuk mendukung operasi dan manajemen. Sistem informasi terdiri dari:
- **Input** - Data yang dimasukkan
- **Process** - Pengolahan data
- **Output** - Informasi yang dihasilkan
- **Storage** - Penyimpanan data
- **Control** - Pengendalian sistem

### 2.2 Basis Data (Database)

Basis data adalah kumpulan data yang terorganisir dan dapat diakses dengan mudah. Dalam proyek ini menggunakan:
- **MySQL** - Relational Database Management System (RDBMS)
- **Normalisasi** - Mengurangi redundansi data
- **Relasi** - Hubungan antar tabel (One-to-Many)

### 2.3 PHP (Hypertext Preprocessor)

PHP adalah bahasa pemrograman server-side yang digunakan untuk membuat aplikasi web dinamis. Keunggulan PHP:
- Open source dan gratis
- Mudah dipelajari
- Kompatibel dengan berbagai database
- Banyak dokumentasi dan komunitas

### 2.4 Web Development

**Frontend:**
- HTML5 - Struktur halaman web
- CSS3 - Styling dan layout
- Bootstrap 5 - Framework CSS responsif
- JavaScript - Interaktivitas

**Backend:**
- PHP - Server-side logic
- MySQL - Database management

---

## 🎨 BAB III - ANALISIS DAN PERANCANGAN

### 3.1 Analisis Kebutuhan

**Kebutuhan Fungsional:**
1. Sistem dapat mengelola data user (registrasi, login, logout)
2. Sistem dapat mengelola data fasilitas (CRUD)
3. Sistem dapat mengelola booking (create, read, update status)
4. Sistem dapat menampilkan jadwal ketersediaan fasilitas
5. Sistem dapat menghasilkan laporan penggunaan fasilitas

**Kebutuhan Non-Fungsional:**
1. Sistem harus responsif (mobile-friendly)
2. Sistem harus aman (password hashing, SQL injection prevention)
3. Sistem harus mudah digunakan (user-friendly)
4. Sistem harus cepat (loading time < 3 detik)

### 3.2 Aktor Sistem

1. **Admin/Pengelola Fasilitas**
   - Mengelola data fasilitas
   - Menyetujui/menolak booking
   - Melihat laporan

2. **User (Mahasiswa/Dosen)**
   - Melihat fasilitas
   - Mengajukan booking
   - Melihat status booking

3. **Guest (Pengunjung)** - Opsional
   - Melihat informasi fasilitas tanpa login

### 3.3 Use Case Diagram

**Use Case User:**
- Login
- Registrasi
- Melihat Daftar Fasilitas
- Melihat Detail Fasilitas
- Mengecek Jadwal Ketersediaan
- Mengajukan Booking
- Melihat Status Booking

**Use Case Admin:**
- Login
- Kelola Fasilitas (CRUD)
- Lihat Daftar Booking
- Proses Booking (Setujui/Tolak)
- Tandai Booking Selesai
- Lihat Laporan

### 3.4 Entity Relationship Diagram (ERD)

**Entitas:**
1. **Users** (id, nama, email, password, role, no_hp, created_at)
2. **Fasilitas** (id, nama, jenis, lokasi, kapasitas, deskripsi, status, created_at)
3. **Booking** (id, kode_booking, user_id, fasilitas_id, tanggal, jam_mulai, jam_selesai, keperluan, status, catatan_admin, created_at)
4. **Log_Aktivitas** (id, user_id, aksi, detail, created_at)

**Relasi:**
- Users (1) ——< (N) Booking
- Fasilitas (1) ——< (N) Booking
- Users (1) ——< (N) Log_Aktivitas

### 3.5 Flowchart

**Flowchart Booking Fasilitas:**
1. Start
2. User login
3. Pilih fasilitas
4. Pilih tanggal dan waktu
5. Sistem cek bentrok jadwal
6. Jika bentrok → Tampilkan error, kembali ke step 4
7. Jika tidak bentrok → Isi keperluan
8. Submit booking
9. Sistem simpan dengan status "pending"
10. Tampilkan konfirmasi
11. End

**Flowchart Proses Booking (Admin):**
1. Start
2. Admin login
3. Lihat daftar booking pending
4. Pilih booking
5. Lihat detail booking
6. Keputusan: Setujui atau Tolak?
7. Jika Setujui → Update status "disetujui"
8. Jika Tolak → Update status "ditolak"
9. Tambah catatan (opsional)
10. Simpan perubahan
11. End

---

## 💻 BAB IV - IMPLEMENTASI

### 4.1 Teknologi yang Digunakan

- **Backend:** PHP 7.4+ (Native, tanpa framework)
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, JavaScript
- **Server:** XAMPP (Apache + MySQL)
- **Tools:** VS Code, phpMyAdmin, Git

### 4.2 Struktur Database

Lihat file: `database/booking_fasilitas.sql`

**Tabel Utama:**
- `users` - 7 kolom
- `fasilitas` - 7 kolom
- `booking` - 11 kolom
- `log_aktivitas` - 5 kolom

### 4.3 Struktur Folder

```
Sistem_Booking/
├── admin/          # Halaman admin
├── assets/         # CSS, JS, images
├── config/         # Konfigurasi
├── database/       # File SQL
├── includes/       # Header, footer
└── *.php           # Halaman user
```

### 4.4 Fitur yang Diimplementasikan

✅ Autentikasi (Login, Register, Logout)
✅ CRUD Fasilitas
✅ Booking Fasilitas dengan validasi bentrok
✅ Approve/Reject Booking
✅ Laporan Penggunaan Fasilitas
✅ Responsive Design
✅ Security (Password Hashing, SQL Injection Prevention)

---

## 🧪 BAB V - PENGUJIAN

### 5.1 Pengujian Fungsional

| No | Fitur | Input | Expected Output | Status |
|----|-------|-------|-----------------|--------|
| 1 | Login Admin | Email & Password benar | Redirect ke dashboard | ✅ Pass |
| 2 | Login User | Email & Password benar | Redirect ke beranda | ✅ Pass |
| 3 | Tambah Fasilitas | Data lengkap | Fasilitas tersimpan | ✅ Pass |
| 4 | Booking Fasilitas | Tanggal & waktu valid | Booking tersimpan | ✅ Pass |
| 5 | Booking Bentrok | Waktu sama dengan booking lain | Error message | ✅ Pass |
| 6 | Approve Booking | Klik setujui | Status jadi "disetujui" | ✅ Pass |
| 7 | Laporan | Pilih bulan & tahun | Tampil data sesuai periode | ✅ Pass |

### 5.2 Pengujian Non-Fungsional

- **Responsiveness:** ✅ Tampil baik di desktop, tablet, mobile
- **Security:** ✅ Password ter-hash, SQL injection prevented
- **Performance:** ✅ Loading time < 2 detik
- **Usability:** ✅ Interface mudah dipahami

---

## 📈 BAB VI - PENUTUP

### 6.1 Kesimpulan

1. Sistem informasi booking fasilitas kampus berhasil dibangun dengan fitur lengkap untuk mengelola data fasilitas dan jadwal penggunaannya.

2. Fitur pengajuan booking online berhasil diimplementasikan dengan validasi bentrok jadwal untuk mencegah double booking.

3. Informasi ketersediaan fasilitas dan status booking disajikan dengan jelas melalui interface yang user-friendly dan responsif.

### 6.2 Saran Pengembangan

1. **Integrasi dengan sistem akademik** untuk sinkronisasi jadwal kuliah
2. **Notifikasi email/WhatsApp** untuk update status booking
3. **Fitur kalender visual** untuk melihat jadwal booking
4. **Export laporan ke PDF/Excel**
5. **Fitur rating dan review** fasilitas
6. **Mobile app** (Android/iOS)

---

**Dibuat untuk keperluan Project Based Learning (PBL)**
**ITB STIKOM Bali - 2025**


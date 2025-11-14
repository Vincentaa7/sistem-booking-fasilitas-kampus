# ✅ Testing Checklist

## Sistem Informasi Booking Fasilitas Kampus

Gunakan checklist ini untuk memastikan semua fitur berfungsi dengan baik sebelum presentasi PBL.

---

## 🔧 Persiapan Testing

- [ ] XAMPP Apache dan MySQL sudah running
- [ ] Database `booking_fasilitas` sudah di-import
- [ ] Aplikasi bisa diakses di `http://localhost/Sistem_Booking`
- [ ] Browser sudah dibuka (Chrome/Firefox/Edge)

---

## 👤 Testing Autentikasi

### Registrasi User Baru

- [ ] Buka halaman registrasi
- [ ] Isi form dengan data valid
- [ ] Klik "Daftar"
- [ ] Muncul pesan sukses
- [ ] Redirect ke halaman login

### Login User

- [ ] Buka halaman login
- [ ] Login dengan email: `surya@student.stikom-bali.ac.id` password: `password`
- [ ] Berhasil login dan redirect ke beranda
- [ ] Nama user muncul di navbar
- [ ] Menu "Booking" dan "Booking Saya" muncul

### Login Admin

- [ ] Logout dari akun user
- [ ] Login dengan email: `admin@stikom-bali.ac.id` password: `password`
- [ ] Berhasil login dan redirect ke dashboard admin
- [ ] Menu admin muncul (Dashboard, Fasilitas, Booking, Laporan)

### Logout

- [ ] Klik dropdown nama user
- [ ] Klik "Logout"
- [ ] Berhasil logout dan redirect ke beranda
- [ ] Menu berubah menjadi "Login" dan "Daftar"

---

## 🏢 Testing Halaman User

### Halaman Beranda

- [ ] Tampil hero section dengan judul
- [ ] Tampil 3 kartu statistik (Total Fasilitas, Booking Hari Ini, Fasilitas Tersedia)
- [ ] Tampil daftar fasilitas unggulan (max 6)
- [ ] Tampil panduan cara booking
- [ ] Footer tampil dengan informasi kontak

### Halaman Fasilitas

- [ ] Tampil semua fasilitas dalam bentuk card
- [ ] Filter berdasarkan jenis berfungsi
- [ ] Search berdasarkan nama berfungsi
- [ ] Tombol "Lihat Detail" berfungsi
- [ ] Badge status (Tersedia/Tidak Tersedia) tampil

### Halaman Detail Fasilitas

- [ ] Informasi fasilitas lengkap tampil
- [ ] Jadwal booking 7 hari ke depan tampil
- [ ] Slot waktu yang sudah dibooking ditandai
- [ ] Tombol "Booking Sekarang" berfungsi (jika login)

### Halaman Booking Form

- [ ] Form booking tampil lengkap
- [ ] Dropdown fasilitas terisi
- [ ] Input tanggal dan waktu berfungsi
- [ ] Validasi bentrok jadwal berfungsi
- [ ] Kode booking otomatis ter-generate
- [ ] Booking berhasil disimpan dengan status "pending"

### Halaman Booking Saya

- [ ] Tampil semua booking milik user yang login
- [ ] Filter berdasarkan status berfungsi
- [ ] Badge status tampil dengan warna yang sesuai
- [ ] Informasi booking lengkap (kode, fasilitas, tanggal, waktu, status)

---

## 👨‍💼 Testing Halaman Admin

### Dashboard Admin

- [ ] Tampil 5 kartu statistik
- [ ] Statistik menampilkan angka yang benar
- [ ] Tampil daftar booking pending (jika ada)
- [ ] Tampil daftar booking hari ini (jika ada)
- [ ] Tombol "Lihat Detail" berfungsi

### Kelola Fasilitas

#### Lihat Daftar Fasilitas

- [ ] Tampil semua fasilitas dalam tabel
- [ ] Filter berdasarkan jenis berfungsi
- [ ] Search berfungsi
- [ ] Tombol aksi (Edit, Toggle Status, Hapus) tampil

#### Tambah Fasilitas

- [ ] Klik "Tambah Fasilitas"
- [ ] Form tambah fasilitas tampil
- [ ] Isi semua field
- [ ] Klik "Simpan"
- [ ] Fasilitas baru muncul di daftar
- [ ] Pesan sukses tampil

#### Edit Fasilitas

- [ ] Klik tombol "Edit" pada salah satu fasilitas
- [ ] Form edit tampil dengan data ter-isi
- [ ] Ubah beberapa field
- [ ] Klik "Update"
- [ ] Perubahan tersimpan
- [ ] Pesan sukses tampil

#### Toggle Status Fasilitas

- [ ] Klik tombol toggle status
- [ ] Konfirmasi muncul
- [ ] Status berubah (Aktif ↔ Nonaktif)
- [ ] Pesan sukses tampil

#### Hapus Fasilitas

- [ ] Klik tombol "Hapus"
- [ ] Konfirmasi muncul
- [ ] Klik "OK"
- [ ] Fasilitas terhapus dari daftar
- [ ] Pesan sukses tampil

### Kelola Booking

#### Lihat Daftar Booking

- [ ] Tampil semua booking dalam tabel
- [ ] Filter berdasarkan status berfungsi
- [ ] Filter berdasarkan tanggal berfungsi
- [ ] Statistik booking tampil
- [ ] Tombol "Detail" berfungsi

#### Detail & Proses Booking

- [ ] Klik "Detail" pada booking dengan status "pending"
- [ ] Informasi lengkap booking tampil
- [ ] Informasi pemohon tampil
- [ ] Form catatan admin tampil
- [ ] Tombol "Setujui" dan "Tolak" tampil

#### Setujui Booking

- [ ] Isi catatan admin (opsional)
- [ ] Klik "Setujui"
- [ ] Konfirmasi muncul
- [ ] Status berubah menjadi "disetujui"
- [ ] Redirect ke daftar booking
- [ ] Pesan sukses tampil

#### Tolak Booking

- [ ] Klik "Detail" pada booking pending lainnya
- [ ] Isi catatan admin (wajib untuk penolakan)
- [ ] Klik "Tolak"
- [ ] Konfirmasi muncul
- [ ] Status berubah menjadi "ditolak"
- [ ] Pesan sukses tampil

#### Tandai Selesai

- [ ] Klik "Detail" pada booking dengan status "disetujui"
- [ ] Tombol "Tandai Selesai" tampil
- [ ] Klik tombol tersebut
- [ ] Status berubah menjadi "selesai"
- [ ] Pesan sukses tampil

### Laporan

#### Lihat Laporan

- [ ] Buka halaman Laporan
- [ ] Pilih bulan dan tahun
- [ ] Klik "Tampilkan"
- [ ] Statistik periode tampil
- [ ] Top 5 fasilitas tampil
- [ ] Tabel detail per fasilitas tampil

#### Cetak Laporan

- [ ] Klik tombol "Cetak Laporan"
- [ ] Dialog print browser muncul
- [ ] Preview print tampil dengan baik
- [ ] Navbar dan tombol tidak ikut tercetak

---

## 🔒 Testing Keamanan

### SQL Injection Prevention

- [ ] Coba input `' OR '1'='1` di form login
- [ ] Login gagal (tidak berhasil bypass)
- [ ] Coba input SQL di search/filter
- [ ] Tidak terjadi error atau data bocor

### XSS Prevention

- [ ] Coba input `<script>alert('XSS')</script>` di form
- [ ] Script tidak dieksekusi
- [ ] Tampil sebagai text biasa

### Session Management

- [ ] Logout dari admin
- [ ] Coba akses `http://localhost/Sistem_Booking/admin/index.php` tanpa login
- [ ] Redirect ke halaman login
- [ ] Pesan error muncul

### Password Hashing

- [ ] Buka phpMyAdmin
- [ ] Lihat tabel `users`
- [ ] Password tersimpan dalam bentuk hash (bukan plain text)

---

## 📱 Testing Responsive Design

### Desktop (1920x1080)

- [ ] Layout tampil dengan baik
- [ ] Semua elemen proporsional
- [ ] Tidak ada overflow

### Tablet (768x1024)

- [ ] Navbar collapse menjadi hamburger menu
- [ ] Card layout menyesuaikan
- [ ] Tabel responsive (scroll horizontal jika perlu)

### Mobile (375x667)

- [ ] Semua halaman tampil dengan baik
- [ ] Text readable tanpa zoom
- [ ] Tombol mudah diklik
- [ ] Form mudah diisi

---

## 🎯 Testing Skenario Lengkap

### Skenario 1: User Booking Fasilitas

1. [ ] User registrasi akun baru
2. [ ] User login
3. [ ] User browse fasilitas
4. [ ] User lihat detail fasilitas
5. [ ] User cek jadwal ketersediaan
6. [ ] User isi form booking
7. [ ] User submit booking
8. [ ] User cek status di "Booking Saya"

### Skenario 2: Admin Proses Booking

1. [ ] Admin login
2. [ ] Admin lihat dashboard (ada booking pending)
3. [ ] Admin klik detail booking
4. [ ] Admin review informasi
5. [ ] Admin setujui booking
6. [ ] Admin cek laporan

### Skenario 3: Bentrok Jadwal

1. [ ] User A booking Ruang A tanggal X jam 10:00-12:00
2. [ ] User B coba booking Ruang A tanggal X jam 11:00-13:00
3. [ ] Sistem menolak dengan pesan error
4. [ ] User B pilih waktu lain
5. [ ] Booking berhasil

---

## 📊 Testing Performa

- [ ] Halaman load dalam < 3 detik
- [ ] Query database efisien (tidak ada N+1 problem)
- [ ] Tidak ada memory leak
- [ ] Tidak ada error di console browser

---

## ✅ Final Check

- [ ] Semua fitur berfungsi dengan baik
- [ ] Tidak ada error PHP
- [ ] Tidak ada error JavaScript di console
- [ ] Design konsisten di semua halaman
- [ ] Data sample sudah disiapkan untuk demo
- [ ] Akun demo sudah disiapkan
- [ ] Dokumentasi lengkap (README, PANDUAN_INSTALASI, DOKUMENTASI_PBL)

---

**Status Testing:** **\_** / **\_** (Total Checklist Passed)

**Tested By:** **********\_**********

**Date:** **********\_**********

**Notes:**

---

---

---

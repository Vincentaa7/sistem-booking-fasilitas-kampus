# 🎤 Panduan Presentasi PBL
## Sistem Informasi Booking Fasilitas Kampus

---

## 📋 Persiapan Sebelum Presentasi

### 1 Hari Sebelum Presentasi:
- [ ] Test semua fitur menggunakan `TESTING_CHECKLIST.md`
- [ ] Siapkan data demo yang menarik
- [ ] Screenshot semua halaman penting
- [ ] Backup database
- [ ] Siapkan laptop dan charger
- [ ] Cek koneksi internet (jika perlu)

### 1 Jam Sebelum Presentasi:
- [ ] Buka XAMPP, start Apache dan MySQL
- [ ] Akses aplikasi di browser, pastikan berjalan
- [ ] Login dengan akun admin dan user untuk test
- [ ] Buka slide presentasi (jika ada)
- [ ] Siapkan catatan poin-poin penting

---

## 🎯 Struktur Presentasi (15-20 Menit)

### 1. Pembukaan (2 menit)
**Yang Disampaikan:**
- Salam dan perkenalan
- Judul proyek: "Sistem Informasi Booking Fasilitas Kampus"
- Studi kasus: ITB STIKOM Bali
- Tujuan proyek

**Contoh Script:**
> "Selamat pagi/siang Bapak/Ibu dosen dan teman-teman. Saya [Nama] akan mempresentasikan proyek PBL saya yang berjudul 'Sistem Informasi Booking Fasilitas Kampus Berbasis Web dengan Studi Kasus ITB STIKOM Bali'. Proyek ini bertujuan untuk memudahkan mahasiswa dan dosen dalam melakukan pemesanan fasilitas kampus secara online."

---

### 2. Latar Belakang & Masalah (3 menit)

**Yang Disampaikan:**
- Kondisi saat ini (manual, tidak terpusat)
- Masalah yang timbul:
  - Data tercecer
  - Benturan jadwal (double booking)
  - Proses lambat
  - Tidak transparan

**Contoh Script:**
> "Saat ini, peminjaman fasilitas kampus masih dilakukan secara manual melalui buku tulis atau WhatsApp. Hal ini menimbulkan beberapa masalah seperti data yang tercecer, sering terjadi benturan jadwal, proses persetujuan yang lambat, dan kurangnya transparansi ketersediaan fasilitas."

**Visual:**
- Slide dengan poin-poin masalah
- Atau langsung ke demo (tunjukkan kondisi ideal dengan sistem)

---

### 3. Solusi & Fitur (3 menit)

**Yang Disampaikan:**
- Solusi: Sistem berbasis web
- Teknologi: PHP, MySQL, Bootstrap
- Fitur untuk User:
  - Lihat fasilitas
  - Cek ketersediaan
  - Booking online
  - Cek status booking
- Fitur untuk Admin:
  - Kelola fasilitas
  - Approve/reject booking
  - Laporan

**Contoh Script:**
> "Solusi yang saya tawarkan adalah sistem informasi berbasis web yang dibangun dengan PHP Native, MySQL, dan Bootstrap. Sistem ini memiliki dua role: User dan Admin. User dapat melihat fasilitas, mengecek ketersediaan, melakukan booking online, dan melihat status booking. Sedangkan Admin dapat mengelola fasilitas, menyetujui atau menolak booking, serta melihat laporan penggunaan fasilitas."

**Visual:**
- Slide dengan list fitur
- Diagram use case (jika ada)

---

### 4. Demo Aplikasi (8-10 menit)

**PENTING:** Ini bagian paling penting! Tunjukkan aplikasi berjalan dengan baik.

#### A. Demo User Flow (4-5 menit)

**Skenario:** Mahasiswa ingin booking ruang rapat

1. **Halaman Beranda**
   - Tunjukkan tampilan homepage
   - Jelaskan statistik yang ditampilkan
   - Tunjukkan daftar fasilitas unggulan

2. **Lihat Fasilitas**
   - Klik menu "Fasilitas"
   - Tunjukkan filter berdasarkan jenis
   - Tunjukkan search
   - Klik "Lihat Detail" pada salah satu fasilitas

3. **Detail Fasilitas**
   - Tunjukkan informasi lengkap fasilitas
   - Tunjukkan jadwal ketersediaan 7 hari
   - Jelaskan slot yang sudah dibooking

4. **Booking Fasilitas**
   - Klik "Booking Sekarang"
   - Isi form booking:
     - Pilih fasilitas
     - Pilih tanggal
     - Pilih jam mulai dan selesai
     - Isi keperluan
   - Klik "Ajukan Booking"
   - Tunjukkan pesan sukses dan kode booking

5. **Cek Status Booking**
   - Klik menu "Booking Saya"
   - Tunjukkan daftar booking
   - Tunjukkan status "pending"

**Script:**
> "Sekarang saya akan demo dari sisi user. Misalnya saya adalah mahasiswa yang ingin booking ruang rapat. Pertama, saya buka halaman beranda... [lakukan demo sesuai langkah di atas]"

#### B. Demo Admin Flow (4-5 menit)

**Skenario:** Admin memproses booking yang masuk

1. **Login Admin**
   - Logout dari user
   - Login sebagai admin
   - Tunjukkan dashboard admin

2. **Dashboard**
   - Tunjukkan statistik (total fasilitas, booking pending, dll)
   - Tunjukkan daftar booking pending
   - Tunjukkan booking hari ini

3. **Proses Booking**
   - Klik menu "Booking"
   - Tunjukkan filter berdasarkan status
   - Klik "Detail" pada booking pending
   - Tunjukkan informasi lengkap booking dan pemohon
   - Isi catatan admin (opsional)
   - Klik "Setujui"
   - Tunjukkan pesan sukses

4. **Kelola Fasilitas**
   - Klik menu "Fasilitas"
   - Tunjukkan daftar fasilitas
   - Klik "Tambah Fasilitas" (tunjukkan form, tidak perlu submit)
   - Klik "Edit" pada salah satu fasilitas (tunjukkan form)
   - Tunjukkan toggle status

5. **Laporan**
   - Klik menu "Laporan"
   - Pilih bulan dan tahun
   - Klik "Tampilkan"
   - Tunjukkan statistik periode
   - Tunjukkan top 5 fasilitas
   - Tunjukkan tabel detail per fasilitas
   - Klik "Cetak Laporan" (tunjukkan preview print)

**Script:**
> "Sekarang saya akan demo dari sisi admin. Admin dapat melihat dashboard dengan statistik lengkap... [lakukan demo sesuai langkah di atas]"

---

### 5. Keunggulan & Keamanan (2 menit)

**Yang Disampaikan:**
- Keunggulan sistem:
  - Responsive (mobile-friendly)
  - User-friendly
  - Real-time availability check
  - Automatic booking code generation
  - Conflict detection (mencegah double booking)
  
- Fitur keamanan:
  - Password hashing
  - SQL injection prevention
  - Session management
  - Role-based access control

**Contoh Script:**
> "Sistem ini memiliki beberapa keunggulan seperti tampilan yang responsive sehingga bisa diakses dari smartphone, pengecekan ketersediaan secara real-time, dan otomatis mencegah bentrok jadwal. Dari sisi keamanan, password di-hash, ada proteksi SQL injection, dan role-based access control."

**Visual:**
- Tunjukkan responsive design (resize browser atau buka di smartphone)
- Tunjukkan di phpMyAdmin bahwa password ter-hash

---

### 6. Penutup & Q&A (2 menit)

**Yang Disampaikan:**
- Kesimpulan
- Manfaat sistem
- Saran pengembangan ke depan
- Terima kasih
- Buka sesi tanya jawab

**Contoh Script:**
> "Sebagai kesimpulan, sistem ini berhasil memudahkan proses booking fasilitas kampus dengan fitur yang lengkap dan keamanan yang terjamin. Ke depannya, sistem ini bisa dikembangkan dengan menambahkan notifikasi email, integrasi dengan sistem akademik, dan mobile app. Terima kasih atas perhatiannya. Saya siap menjawab pertanyaan."

---

## 💡 Tips Presentasi

### Do's ✅
- **Bicara dengan jelas dan percaya diri**
- **Tatap audiens, jangan hanya lihat layar**
- **Jelaskan dengan bahasa sederhana, hindari jargon berlebihan**
- **Tunjukkan antusiasme terhadap proyek Anda**
- **Siapkan jawaban untuk pertanyaan umum**
- **Test aplikasi sebelum presentasi**
- **Backup plan jika ada masalah teknis**

### Don'ts ❌
- **Jangan membaca slide**
- **Jangan terburu-buru**
- **Jangan panik jika ada error kecil**
- **Jangan berbicara terlalu teknis**
- **Jangan lupa manage waktu**

---

## 🤔 Antisipasi Pertanyaan

### Pertanyaan Umum & Jawaban:

**Q: Kenapa tidak pakai framework seperti Laravel atau CodeIgniter?**
A: Untuk proyek PBL ini, saya menggunakan PHP Native agar lebih memahami fundamental pemrograman web dan alur kerja PHP secara mendalam. Namun, konsep yang saya terapkan bisa dengan mudah diadaptasi ke framework.

**Q: Bagaimana sistem mencegah double booking?**
A: Sistem melakukan pengecekan di database sebelum menyimpan booking baru. Jika ada booking lain di fasilitas yang sama dengan waktu yang overlap, sistem akan menolak dan menampilkan pesan error.

**Q: Apakah ada notifikasi email?**
A: Untuk versi saat ini, notifikasi ditampilkan di dalam sistem. Namun, ini adalah salah satu fitur yang bisa dikembangkan ke depannya dengan menggunakan library seperti PHPMailer.

**Q: Bagaimana keamanan password?**
A: Password di-hash menggunakan fungsi `password_hash()` PHP dengan algoritma bcrypt sebelum disimpan ke database. Jadi password tidak tersimpan dalam bentuk plain text.

**Q: Apakah bisa diakses dari smartphone?**
A: Ya, sistem ini responsive menggunakan Bootstrap 5, jadi bisa diakses dengan baik dari desktop, tablet, maupun smartphone.

**Q: Berapa lama waktu pengembangan?**
A: Pengembangan sistem ini memakan waktu sekitar [sesuaikan] minggu, termasuk analisis, perancangan, implementasi, dan testing.

**Q: Apa kendala yang dihadapi saat development?**
A: Kendala utama adalah [sesuaikan, contoh: implementasi validasi bentrok jadwal, memastikan UI responsive di semua device, dll]. Namun, dengan riset dan trial-error, kendala tersebut bisa diatasi.

---

## 📸 Checklist Presentasi

**Sebelum Mulai:**
- [ ] Laptop sudah dinyalakan
- [ ] XAMPP Apache & MySQL running
- [ ] Browser sudah dibuka dengan aplikasi
- [ ] Slide presentasi siap (jika ada)
- [ ] Catatan poin penting siap
- [ ] Smartphone untuk demo responsive (opsional)

**Saat Presentasi:**
- [ ] Perkenalan diri
- [ ] Jelaskan latar belakang
- [ ] Jelaskan solusi dan fitur
- [ ] Demo user flow
- [ ] Demo admin flow
- [ ] Jelaskan keunggulan
- [ ] Kesimpulan
- [ ] Q&A

**Setelah Presentasi:**
- [ ] Terima kasih kepada audiens
- [ ] Simpan feedback untuk perbaikan
- [ ] Update dokumentasi jika perlu

---

## 🎬 Skenario Demo Alternatif

Jika waktu terbatas (10 menit):

1. **Pembukaan** (1 menit)
2. **Masalah & Solusi** (2 menit)
3. **Demo Singkat** (5 menit)
   - User: Lihat fasilitas → Booking
   - Admin: Dashboard → Approve booking → Laporan
4. **Penutup & Q&A** (2 menit)

---

**Semoga sukses presentasinya! 🎉**

**Remember:** Confidence is key! Anda sudah membangun sistem yang bagus, sekarang tinggal tunjukkan dengan percaya diri.


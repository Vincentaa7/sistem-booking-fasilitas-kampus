-- ============================================
-- Database: booking_fasilitas
-- Sistem Informasi Booking Fasilitas Kampus
-- ITB STIKOM Bali
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS booking_fasilitas;
USE booking_fasilitas;

-- ============================================
-- Tabel: users
-- Menyimpan data pengguna (admin dan user)
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    no_hp VARCHAR(20),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Tabel: fasilitas
-- Menyimpan data fasilitas kampus
-- ============================================
CREATE TABLE fasilitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jenis VARCHAR(50) NOT NULL,
    lokasi VARCHAR(100) NOT NULL,
    kapasitas INT NOT NULL,
    deskripsi TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_jenis (jenis)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Tabel: booking
-- Menyimpan data pemesanan fasilitas
-- ============================================
CREATE TABLE booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    fasilitas_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    keperluan TEXT NOT NULL,
    status ENUM('pending', 'disetujui', 'ditolak', 'selesai') DEFAULT 'pending',
    catatan_admin TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (fasilitas_id) REFERENCES fasilitas(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal),
    INDEX idx_user (user_id),
    INDEX idx_fasilitas (fasilitas_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Tabel: log_aktivitas (Opsional)
-- Menyimpan log aktivitas pengguna
-- ============================================
CREATE TABLE log_aktivitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    aksi VARCHAR(100) NOT NULL,
    detail TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Data Awal: Admin Default
-- ============================================
-- Password: password (sudah di-hash dengan password_hash)
INSERT INTO users (nama, email, password, role, no_hp) VALUES
('Administrator', 'admin@stikom-bali.ac.id', '$2y$10$ckXQqlwQl.7mRyoxq6uDjudSAFS38iDzkoY1MEnhKiHxnrF421VUC', 'admin', '081234567890');

-- ============================================
-- Data Awal: User Contoh
-- ============================================
-- Password: password (sudah di-hash dengan password_hash)
INSERT INTO users (nama, email, password, role, no_hp) VALUES
('I Made Surya', 'surya@student.stikom-bali.ac.id', '$2y$10$ckXQqlwQl.7mRyoxq6uDjudSAFS38iDzkoY1MEnhKiHxnrF421VUC', 'user', '081234567891'),
('Ni Putu Ayu', 'ayu@student.stikom-bali.ac.id', '$2y$10$ckXQqlwQl.7mRyoxq6uDjudSAFS38iDzkoY1MEnhKiHxnrF421VUC', 'user', '081234567892');

-- ============================================
-- Data Awal: Fasilitas Kampus
-- ============================================
INSERT INTO fasilitas (nama, jenis, lokasi, kapasitas, deskripsi, status) VALUES
('Lab Komputer 1', 'Lab', 'Gedung A Lantai 2', 40, 'Laboratorium komputer dengan 40 unit PC, dilengkapi proyektor dan AC', 'aktif'),
('Lab Komputer 2', 'Lab', 'Gedung A Lantai 3', 35, 'Laboratorium komputer dengan 35 unit PC, dilengkapi proyektor dan AC', 'aktif'),
('Lab Multimedia', 'Lab', 'Gedung B Lantai 2', 30, 'Laboratorium multimedia dengan peralatan editing video dan audio', 'aktif'),
('Ruang Kelas A.101', 'Kelas', 'Gedung A Lantai 1', 50, 'Ruang kelas standar dengan kapasitas 50 mahasiswa, dilengkapi proyektor', 'aktif'),
('Ruang Kelas A.201', 'Kelas', 'Gedung A Lantai 2', 45, 'Ruang kelas standar dengan kapasitas 45 mahasiswa, dilengkapi proyektor', 'aktif'),
('Ruang Kelas B.101', 'Kelas', 'Gedung B Lantai 1', 50, 'Ruang kelas standar dengan kapasitas 50 mahasiswa, dilengkapi proyektor', 'aktif'),
('Aula Utama', 'Aula', 'Gedung C Lantai 1', 300, 'Aula besar untuk acara kampus, dilengkapi sound system dan proyektor', 'aktif'),
('Ruang Rapat 1', 'Ruang Rapat', 'Gedung A Lantai 4', 20, 'Ruang rapat dengan meja bundar, AC, dan proyektor', 'aktif'),
('Ruang Rapat 2', 'Ruang Rapat', 'Gedung B Lantai 3', 15, 'Ruang rapat kecil dengan fasilitas standar', 'aktif'),
('Ruang Seminar', 'Aula', 'Gedung C Lantai 2', 100, 'Ruang seminar dengan kapasitas 100 orang, dilengkapi sound system', 'aktif');

-- ============================================
-- Data Contoh: Booking
-- ============================================
INSERT INTO booking (kode_booking, user_id, fasilitas_id, tanggal, jam_mulai, jam_selesai, keperluan, status) VALUES
('BKF-2025-001', 2, 1, '2025-01-20', '08:00:00', '10:00:00', 'Praktikum Pemrograman Web', 'disetujui'),
('BKF-2025-002', 2, 7, '2025-01-25', '13:00:00', '17:00:00', 'Seminar Teknologi Informasi', 'pending'),
('BKF-2025-003', 3, 8, '2025-01-22', '09:00:00', '11:00:00', 'Rapat Organisasi Mahasiswa', 'disetujui');


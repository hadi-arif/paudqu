-- =====================================================================
-- PAUDqu - Skema database (aman dijalankan berulang kali)
-- Cocok untuk instalasi baru MAUPUN database lama yang sudah ada
-- (khusus XAMPP/MariaDB). Cukup Import file ini lewat phpMyAdmin.
-- =====================================================================
CREATE DATABASE IF NOT EXISTS db_paud;
USE db_paud;

-- Tabel Akun Wali (Sign Up)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_wali VARCHAR(100) NOT NULL,
    email_telepon VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Data Pendaftaran Murid Baru
CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT, -- Menghubungkan ke tabel users
    pilihan_kelas VARCHAR(20),
    nama_lengkap_anak VARCHAR(100) NOT NULL,
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    nama_ayah VARCHAR(100),
    pekerjaan_ayah VARCHAR(100),
    nama_ibu VARCHAR(100),
    pekerjaan_ibu VARCHAR(100),
    nomor_kontak VARCHAR(20),
    alamat_rumah TEXT,
    -- Nama file yang diupload
    file_kk VARCHAR(255),
    file_akta VARCHAR(255),
    file_foto VARCHAR(255),
    status_pendaftaran ENUM('Pending', 'Diterima', 'Ditolak') DEFAULT 'Pending',
    tahun_ajaran VARCHAR(20),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Untuk database lama yang dibuat dari versi SQL sebelumnya:
-- tambahkan kolom yang dipakai aplikasi jika belum ada.
ALTER TABLE pendaftaran ADD COLUMN IF NOT EXISTS pilihan_kelas VARCHAR(20) AFTER user_id;
ALTER TABLE pendaftaran ADD COLUMN IF NOT EXISTS tempat_lahir VARCHAR(100) AFTER nama_lengkap_anak;
ALTER TABLE pendaftaran ADD COLUMN IF NOT EXISTS alamat_rumah TEXT AFTER nomor_kontak;

-- Tabel Data Pembayaran (Bukti Transfer/Bayar)
CREATE TABLE IF NOT EXISTS pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pendaftaran_id INT,
    metode_pembayaran VARCHAR(50),
    bukti_pembayaran VARCHAR(255),
    status_verifikasi VARCHAR(50) DEFAULT 'Pending',
    FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran(id) ON DELETE CASCADE
);

-- Tabel Pengaturan Sistem / Identitas Sekolah
CREATE TABLE IF NOT EXISTS pengaturan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_sekolah VARCHAR(100),
    alamat_sekolah TEXT,
    nama_kepsek VARCHAR(100),
    email_sekolah VARCHAR(100),
    isi_kop_surat TEXT,
    logo_sekolah VARCHAR(255)
);

-- Baris awal pengaturan (dibutuhkan agar menu Pengaturan bisa menyimpan data)
INSERT INTO pengaturan (id, nama_sekolah, alamat_sekolah, nama_kepsek, email_sekolah, isi_kop_surat)
SELECT 1, 'PAUDQu Al-Ikhlas', '', '', '', ''
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM pengaturan WHERE id = 1);

-- Tabel Pesan Masuk (formulir "Hubungi Kami" di halaman utama)
CREATE TABLE IF NOT EXISTS pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengirim VARCHAR(100),
    no_hp VARCHAR(20),
    isi_pesan TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Membuat Database
CREATE DATABASE IF NOT EXISTS ppdb2;
USE ppdb2;

-- Tabel untuk menyimpan data login admin
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL -- Akan di-hash
);

-- Tabel utama untuk data calon siswa
CREATE TABLE calon_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- Akan di-hash
    alamat TEXT,
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    asal_sekolah VARCHAR(100),
    status_verifikasi ENUM('menunggu', 'diverifikasi', 'ditolak', 'revisi') DEFAULT 'menunggu',
    catatan_revisi TEXT, -- Diisi oleh admin jika minta revisi
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel untuk data orang tua/wali
CREATE TABLE data_orangtua (
    id INT AUTO_INCREMENT PRIMARY KEY,
    calon_siswa_id INT NOT NULL,
    nama_ayah VARCHAR(100),
    pekerjaan_ayah VARCHAR(50),
    nama_ibu VARCHAR(100),
    pekerjaan_ibu VARCHAR(50),
    no_hp_orangtua VARCHAR(15),
    FOREIGN KEY (calon_siswa_id) REFERENCES calon_siswa(id) ON DELETE CASCADE
);

-- Tabel untuk menyimpan path dokumen yang di-upload
CREATE TABLE dokumen_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    calon_siswa_id INT NOT NULL,
    jenis_dokumen ENUM('ijazah_smp', 'kartu_keluarga', 'foto_siswa'),
    path_file VARCHAR(255) NOT NULL,
    FOREIGN KEY (calon_siswa_id) REFERENCES calon_siswa(id) ON DELETE CASCADE
);

-- Tabel master untuk jurusan
CREATE TABLE jurusan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jurusan VARCHAR(100) NOT NULL,
    kuota INT DEFAULT 0
);

-- Tabel untuk menyimpan pilihan jurusan siswa
CREATE TABLE pilihan_jurusan_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    calon_siswa_id INT NOT NULL,
    jurusan_id INT NOT NULL,
    urutan_pilihan INT NOT NULL, -- Pilihan ke-1, ke-2, dst.
    FOREIGN KEY (calon_siswa_id) REFERENCES calon_siswa(id) ON DELETE CASCADE,
    FOREIGN KEY (jurusan_id) REFERENCES jurusan(id) ON DELETE CASCADE
);

-- Insert data admin default untuk login pertama kali
-- Ganti password ini dengan hash yang aman. Contoh menggunakan password 'admin123'
-- Data admin default baru. Sebaiknya password ini di-hash.
INSERT INTO admins (nama_lengkap, username, password) VALUES ('AlliciaCIA', 'AlliciaCIA', 'ciaimup');

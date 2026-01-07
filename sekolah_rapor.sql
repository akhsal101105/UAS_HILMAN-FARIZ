-- Buat database
CREATE DATABASE IF NOT EXISTS sekolah_rapor;
USE sekolah_rapor;

-- Tabel admin (untuk login)
CREATE TABLE admin (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    level ENUM('admin', 'guru') DEFAULT 'admin'
);

-- Insert admin default
INSERT INTO admin (username, password, nama_lengkap, level) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Utama', 'admin');
-- Password: password

-- Tabel siswa
CREATE TABLE siswa (
    nis VARCHAR(20) PRIMARY KEY,
    nama_siswa VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat TEXT,
    kelas VARCHAR(10) NOT NULL,
    tahun_ajaran VARCHAR(20) NOT NULL
);

-- Tabel mata pelajaran
CREATE TABLE mata_pelajaran (
    kode_mapel VARCHAR(10) PRIMARY KEY,
    nama_mapel VARCHAR(100) NOT NULL,
    kategori ENUM('Umum', 'Kejuruan') DEFAULT 'Umum',
    kkm INT DEFAULT 75
);

-- Tabel guru
CREATE TABLE guru (
    nip VARCHAR(20) PRIMARY KEY,
    nama_guru VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    mapel_diampu VARCHAR(10),
    no_telp VARCHAR(15),
    FOREIGN KEY (mapel_diampu) REFERENCES mata_pelajaran(kode_mapel)
);

-- Tabel nilai
CREATE TABLE nilai (
    id_nilai INT PRIMARY KEY AUTO_INCREMENT,
    nis VARCHAR(20),
    kode_mapel VARCHAR(10),
    nilai_uh1 DECIMAL(5,2),
    nilai_uh2 DECIMAL(5,2),
    nilai_uts DECIMAL(5,2),
    nilai_uas DECIMAL(5,2),
    semester ENUM('Ganjil', 'Genap') NOT NULL,
    tahun_ajaran VARCHAR(20) NOT NULL,
    FOREIGN KEY (nis) REFERENCES siswa(nis),
    FOREIGN KEY (kode_mapel) REFERENCES mata_pelajaran(kode_mapel)
);

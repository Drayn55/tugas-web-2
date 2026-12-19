-- Database utama aplikasi (gabungan semua fitur)
CREATE DATABASE IF NOT EXISTS `db_akademik`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_akademik`;

-- 1. Tabel Admin (Login)
CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `admin` (`username`, `password`, `nama_lengkap`)
VALUES ('admin', 'admin', 'Administrator');

-- 2. Tabel Mahasiswa (Master Data)
CREATE TABLE IF NOT EXISTS `mahasiswa` (
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `jurusan` varchar(50) NOT NULL,
  `angkatan` year(4) NOT NULL,
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Tabel Mata Kuliah (Master Data)
CREATE TABLE IF NOT EXISTS `mata_kuliah` (
  `kode_mk` varchar(15) NOT NULL,
  `nama_mk` varchar(100) NOT NULL,
  `nama_dosen` varchar(100) DEFAULT NULL,
  `sks` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  PRIMARY KEY (`kode_mk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Tabel Nilai (Transaksi Inputan Nilai - berelasi ke mahasiswa & mata_kuliah)
CREATE TABLE IF NOT EXISTS `nilai` (
  `id_nilai` int(11) NOT NULL AUTO_INCREMENT,
  `nim` varchar(20) NOT NULL,
  `kode_mk` varchar(15) NOT NULL,
  `nilai` int(11) NOT NULL,
  `grade` char(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_nilai`),
  KEY `idx_nilai_nim` (`nim`),
  KEY `idx_nilai_kode_mk` (`kode_mk`),
  CONSTRAINT `fk_nilai_mahasiswa` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_nilai_mata_kuliah` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode_mk`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

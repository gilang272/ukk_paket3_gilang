-- =============================================
-- DATABASE: pengaduan_sekolah
-- =============================================
CREATE DATABASE IF NOT EXISTS `pengaduan_sekolah`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `pengaduan_sekolah`;

-- ---------------------------------------------
-- Tabel: admin (role: admin | kepala_sekolah)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id`       INT(5) NOT NULL AUTO_INCREMENT,
  `nama`     VARCHAR(100) NOT NULL,
  `username` VARCHAR(50)  NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role`     ENUM('admin','kepala_sekolah') NOT NULL DEFAULT 'kepala_sekolah',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------
-- Tabel: siswa
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `siswa` (
  `id`       INT(5) NOT NULL AUTO_INCREMENT,
  `nis`      VARCHAR(10)  NOT NULL UNIQUE,
  `nama`     VARCHAR(100) NOT NULL,
  `kelas`    VARCHAR(10)  NOT NULL,
  `username` VARCHAR(50)  NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------
-- Tabel: kategori
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `kategori` (
  `id_kategori`  INT(5)       NOT NULL AUTO_INCREMENT,
  `ket_kategori` VARCHAR(30)  NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------
-- Tabel: pengaduan (aspirasi)
-- ---------------------------------------------
CREATE TABLE IF NOT EXISTS `pengaduan` (
  `id_pengaduan` INT(5)       NOT NULL AUTO_INCREMENT,
  `nis`          VARCHAR(10)  NOT NULL,
  `id_kategori`  INT(5)       NOT NULL,
  `lokasi`       VARCHAR(50)  NOT NULL,
  `ket`          VARCHAR(255) NOT NULL,
  `status`       ENUM('Menunggu','Proses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `feedback`     TEXT         DEFAULT NULL,
  `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengaduan`),
  FOREIGN KEY (`nis`)         REFERENCES `siswa`(`nis`)               ON UPDATE CASCADE ON DELETE CASCADE,
  FOREIGN KEY (`id_kategori`) REFERENCES `kategori`(`id_kategori`)    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- DATA AWAL
-- =============================================

-- Kategori
INSERT INTO `kategori` (`ket_kategori`) VALUES
  ('Fasilitas'),
  ('Kebersihan'),
  ('Keamanan'),
  ('Pelayanan'),
  ('Lainnya');

-- Admin (password: admin123)
INSERT INTO `admin` (`nama`, `username`, `password`, `role`) VALUES
  ('Super Admin',    'admin',  MD5('admin123'),  'admin'),
  ('Kepala Sekolah', 'kepsek', MD5('kepsek123'), 'kepala_sekolah');

-- Siswa (password: siswa123)
INSERT INTO `siswa` (`nis`, `nama`, `kelas`, `username`, `password`) VALUES
  ('1234567890', 'Budi Santoso',  'XII IPA 1', 'budi',  MD5('siswa123')),
  ('0987654321', 'Siti Rahayu',   'XI IPS 2',  'siti',  MD5('siswa123')),
  ('1122334455', 'Andi Pratama',  'X IPA 3',   'andi',  MD5('siswa123'));

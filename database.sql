-- Database: karang_taruna
CREATE DATABASE IF NOT EXISTS karang_taruna DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE karang_taruna;

-- table: admins
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) DEFAULT 'Administrator'
) ENGINE=InnoDB;

INSERT INTO admins (username, password, name) VALUES
('admin', MD5('admin123'), 'Admin Utama');

-- table: pengurus (structure/leadership)
CREATE TABLE IF NOT EXISTS pengurus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  kontak VARCHAR(50),
  foto VARCHAR(255),
  periode VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- table: anggota
CREATE TABLE IF NOT EXISTS anggota (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  tanggal_lahir DATE NULL,
  alamat TEXT,
  jenis_kelamin ENUM('L','P') DEFAULT 'L',
  no_hp VARCHAR(50),
  keahlian VARCHAR(255),
  foto VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- table: kegiatan
CREATE TABLE IF NOT EXISTS kegiatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  deskripsi TEXT,
  lokasi VARCHAR(200),
  tanggal DATE,
  dokumentasi VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- table: pengumuman
CREATE TABLE IF NOT EXISTS pengumuman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  isi TEXT,
  tanggal DATE DEFAULT (CURRENT_DATE),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- sample pengurus
INSERT INTO pengurus (nama, jabatan, kontak, periode) VALUES
('Ridwan Nur Rohman', 'Ketua', '0812xxxx', '2024-2026'),
('Muhamad Jamil', 'Wakil Ketua', '0812xxxx', '2024-2026');

-- sample kegiatan
INSERT INTO kegiatan (judul, deskripsi, lokasi, tanggal) VALUES
('Penanaman Pohon Bersama Warga', 'Kegiatan penanaman pohon di Taman Desa', 'Taman Sentra', '2025-06-21');

-- sample pengumuman
INSERT INTO pengumuman (judul, isi, tanggal) VALUES
('Rapat Persiapan Kegiatan', 'Rapat akan dilaksanakan pada hari Minggu, 10:00 WIB di kantor Karang Taruna', '2025-06-01');


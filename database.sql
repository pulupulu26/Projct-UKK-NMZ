-- Database: perpus
CREATE DATABASE IF NOT EXISTS perpus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpus;

-- Tabel kategori buku
CREATE TABLE IF NOT EXISTS kategori (
  id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  deskripsi TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel penulis
CREATE TABLE IF NOT EXISTS penulis (
  id_penulis INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_penulis VARCHAR(150) NOT NULL,
  kontak VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel buku
CREATE TABLE IF NOT EXISTS buku (
  id_buku INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  id_kategori INT UNSIGNED NOT NULL,
  id_penulis INT UNSIGNED,
  isbn VARCHAR(25) UNIQUE,
  penerbit VARCHAR(150),
  tahun_terbit SMALLINT UNSIGNED,
  jumlah INT UNSIGNED DEFAULT 0,
  lokasi VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (id_penulis) REFERENCES penulis(id_penulis) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabel anggota perpustakaan
CREATE TABLE IF NOT EXISTS anggota (
  id_anggota INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200) NOT NULL,
  alamat TEXT,
  telepon VARCHAR(50),
  email VARCHAR(150),
  status ENUM('aktif','nonaktif') DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel pengguna aplikasi
CREATE TABLE IF NOT EXISTS users (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(150) UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(200),
  level ENUM('admin','petugas') DEFAULT 'petugas',
  telepon VARCHAR(50),
  foto_profil VARCHAR(255),
  status ENUM('aktif','nonaktif') DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel peminjaman buku
CREATE TABLE IF NOT EXISTS peminjaman (
  id_peminjaman INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_anggota INT UNSIGNED NOT NULL,
  id_buku INT UNSIGNED NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  tanggal_pinjam DATE NOT NULL,
  tanggal_kembali DATE NOT NULL,
  tanggal_pengembalian DATE,
  status ENUM('dipinjam','kembali','terlambat') DEFAULT 'dipinjam',
  denda DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Contoh data awal
INSERT INTO users (username, email, password, nama_lengkap, level) VALUES
('admin', 'admin@perpus.com', 'admin123', 'Administrator', 'admin');

INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Fiksi', 'Buku cerita dan novel'),
('Non-Fiksi', 'Buku referensi dan pengetahuan');

INSERT INTO penulis (nama_penulis) VALUES
('Pramudya Ananta Toer'),
('Benedict Carey');

INSERT INTO buku (judul, id_kategori, id_penulis, isbn, penerbit, tahun_terbit, jumlah, lokasi) VALUES
('Cerita Nusantara', 1, 1, '9781234567890', 'Penerbit A', 2020, 5, 'Rak A1'),
('Sehat dengan Otak', 2, 2, '9780987654321', 'Penerbit B', 2022, 3, 'Rak B2');

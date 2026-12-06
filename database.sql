CREATE DATABASE IF NOT EXISTS kasir_mini
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kasir_mini;

CREATE TABLE IF NOT EXISTS produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  kode_produk VARCHAR(30) NOT NULL UNIQUE,
  nama_produk VARCHAR(120) NOT NULL,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  kode_transaksi VARCHAR(40) NOT NULL UNIQUE,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  bayar DECIMAL(12,2) NOT NULL DEFAULT 0,
  kembalian DECIMAL(12,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_transaksi (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT NOT NULL,
  id_produk INT NULL,
  nama_produk VARCHAR(120) NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  jumlah INT NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  CONSTRAINT fk_detail_transaksi FOREIGN KEY (id_transaksi)
    REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
  CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk)
    REFERENCES produk(id_produk) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Data contoh agar halaman transaksi bisa langsung dicoba.
INSERT INTO produk (kode_produk, nama_produk, harga, stok) VALUES
('ATK001', 'Buku Tulis', 5000, 30),
('ATK002', 'Pulpen', 3000, 50),
('ATK003', 'Pensil 2B', 2500, 40),
('ATK004', 'Penghapus', 2000, 25)
ON DUPLICATE KEY UPDATE nama_produk = VALUES(nama_produk);

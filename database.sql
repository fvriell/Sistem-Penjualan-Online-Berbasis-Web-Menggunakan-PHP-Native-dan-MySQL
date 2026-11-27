-- ============================================================
-- Database : db_penjualan_online
-- Skema ini disusun dari query yang dipakai di folder functions/
-- Jalankan lewat phpMyAdmin (tab Import / SQL) atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_penjualan_online
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_penjualan_online;

CREATE TABLE IF NOT EXISTS users (
  id_user    INT AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  email      VARCHAR(100) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('admin','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id_kategori   INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
  id_produk   INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  nama_produk VARCHAR(150) NOT NULL,
  deskripsi   TEXT,
  harga       DECIMAL(12,2) NOT NULL,
  stok        INT NOT NULL DEFAULT 0,
  gambar      VARCHAR(255),
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS keranjang (
  id_keranjang INT AUTO_INCREMENT PRIMARY KEY,
  id_user      INT NOT NULL,
  id_produk    INT NOT NULL,
  jumlah       INT NOT NULL DEFAULT 1,
  FOREIGN KEY (id_user)   REFERENCES users(id_user)   ON DELETE CASCADE,
  FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  id_user      INT NOT NULL,
  total        DECIMAL(14,2) NOT NULL,
  tanggal      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status       ENUM('pending','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_transaksi (
  id_detail    INT AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT NOT NULL,
  id_produk    INT NOT NULL,
  harga        DECIMAL(12,2) NOT NULL,
  jumlah       INT NOT NULL,
  subtotal     DECIMAL(14,2) NOT NULL,
  FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi),
  FOREIGN KEY (id_produk)    REFERENCES produk(id_produk)
) ENGINE=InnoDB;

-- Data awal (opsional): beberapa kategori contoh
INSERT INTO kategori (nama_kategori) VALUES ('Elektronik'), ('Fashion'), ('Makanan');

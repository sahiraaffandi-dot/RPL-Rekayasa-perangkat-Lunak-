CREATE DATABASE IF NOT EXISTS hirakitchen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hirakitchen;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS pemilik;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE pemilik (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(40) NOT NULL UNIQUE,
  nama VARCHAR(150) NOT NULL,
  kategori VARCHAR(80) NOT NULL,
  deskripsi TEXT,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0,
  satuan VARCHAR(60) NOT NULL DEFAULT 'pack',
  status_stok ENUM('ready_stock','pre_order') NOT NULL DEFAULT 'ready_stock',
  stok INT NOT NULL DEFAULT 0,
  gambar VARCHAR(180) NOT NULL DEFAULT 'risol-mayo.jpg',
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pesanan (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  nomor_pesanan VARCHAR(32) NOT NULL UNIQUE,
  nama_pelanggan VARCHAR(120) NOT NULL,
  no_whatsapp VARCHAR(30) NOT NULL,
  alamat TEXT NOT NULL,
  kota VARCHAR(80) NOT NULL,
  jadwal_pengiriman ENUM('reguler','pre_order') NOT NULL DEFAULT 'reguler',
  metode_pembayaran ENUM('bca','mandiri') NOT NULL DEFAULT 'bca',
  catatan TEXT NULL,
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
  ongkir DECIMAL(12,2) NOT NULL DEFAULT 0,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('menunggu_konfirmasi','disetujui','ditolak','diproses','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_konfirmasi',
  catatan_pemilik TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pesanan_status (status),
  INDEX idx_pesanan_nomor (nomor_pesanan)
) ENGINE=InnoDB;

CREATE TABLE detail_pesanan (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id BIGINT NOT NULL,
  produk_id INT NULL,
  nama_produk VARCHAR(150) NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  jumlah INT NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  varian VARCHAR(100) NULL,
  CONSTRAINT fk_detail_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  CONSTRAINT fk_detail_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE transaksi (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id BIGINT NOT NULL UNIQUE,
  nomor_transaksi VARCHAR(36) NOT NULL UNIQUE,
  bank ENUM('bca','mandiri') NOT NULL,
  jumlah DECIMAL(12,2) NOT NULL,
  status ENUM('menunggu_persetujuan','menunggu_pembayaran','menunggu_verifikasi','lunas','dibatalkan','refund_diproses','refund_selesai') NOT NULL DEFAULT 'menunggu_persetujuan',
  bukti_transfer VARCHAR(190) NULL,
  waktu_verifikasi DATETIME NULL,
  jumlah_refund DECIMAL(12,2) NULL,
  catatan_refund TEXT NULL,
  bukti_refund VARCHAR(190) NULL,
  status_refund ENUM('tidak_ada','menunggu','selesai') NOT NULL DEFAULT 'tidak_ada',
  waktu_refund DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_transaksi_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO pemilik (nama,email,password) VALUES
('Pemilik HiraKitchen','owner@hirakitchen.com','$2y$12$K5RaKNQarZHDaOiTEOrE/OGjtil/SQoEeoH7ry150Oj9C.MOykPK2');

INSERT INTO produk (sku,nama,kategori,deskripsi,harga,satuan,status_stok,stok,gambar) VALUES
('HK-FRZ-RSM01','Risol Mayo Smoke Beef & Keju Melt','Pastel & Risol','Kulit risol tipis lentur dengan balutan tepung panir renyah keemasan. Berisi smoke beef, keju cheddar, telur, dan saus mayo creamy khas HiraKitchen.',45000,'pack isi 10 pcs','ready_stock',14,'risol-mayo.jpg'),
('HK-FRZ-DAM02','Dimsum Ayam Udang Mentai','Dimsum & Siomay','Dimsum homemade dengan daging ayam dan udang cincang yang padat, disajikan bersama saus mentai gurih.',55000,'pack isi 12 pcs','pre_order',20,'dimsum-mentai.jpg'),
('HK-FRZ-BDK03','Bitterballen Daging Keju Melt','Snack & Keju','Bola ragout daging sapi berbumbu dengan lapisan renyah dan isian keju yang lumer.',42000,'pack isi 10 pcs','ready_stock',18,'bitterballen.jpg'),
('HK-FRZ-PAS04','Pastel Ayam Sayur Telur Gurih','Pastel & Risol','Kulit pastel renyah dengan isian ayam, wortel, bihun, dan telur yang gurih.',38000,'pack isi 8 pcs','ready_stock',22,'pastel-ayam.jpg');

-- Database Sistem Faktur Penjualan
-- Ujikom - Sertifikasi Kompetensi Pemrogram

CREATE DATABASE IF NOT EXISTS db_faktur;
USE db_faktur;

-- Tabel Perusahaan
CREATE TABLE IF NOT EXISTS perusahaan (
    id_perusahaan INT AUTO_INCREMENT PRIMARY KEY,
    nama_perusahaan VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telp VARCHAR(20),
    fax VARCHAR(20),
    no_izin VARCHAR(100),
    email VARCHAR(100),
    website VARCHAR(100)
) ENGINE=InnoDB;

-- Tabel Customer
CREATE TABLE IF NOT EXISTS customer (
    id_customer INT AUTO_INCREMENT PRIMARY KEY,
    nama_customer VARCHAR(100) NOT NULL,
    perusahaan_cust VARCHAR(100),
    alamat TEXT,
    no_telp VARCHAR(20)
) ENGINE=InnoDB;

-- Tabel Produk
CREATE TABLE IF NOT EXISTS produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    jenis VARCHAR(50),
    stock INT NOT NULL DEFAULT 0,
    satuan VARCHAR(20),
    batch_ed VARCHAR(100)
) ENGINE=InnoDB;

-- Tabel Faktur (Header Transaksi)
CREATE TABLE IF NOT EXISTS faktur (
    no_faktur VARCHAR(20) PRIMARY KEY,
    tgl_faktur DATE NOT NULL,
    due_date DATE,
    metode_bayar VARCHAR(50),
    ppn DECIMAL(12,2) DEFAULT 0,
    dp DECIMAL(12,2) DEFAULT 0,
    grand_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    user VARCHAR(50),
    id_customer INT,
    id_perusahaan INT,
    FOREIGN KEY (id_customer) REFERENCES customer(id_customer) ON DELETE SET NULL,
    FOREIGN KEY (id_perusahaan) REFERENCES perusahaan(id_perusahaan) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Tabel Detail Faktur
CREATE TABLE IF NOT EXISTS detail_faktur (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT NOT NULL,
    no_faktur VARCHAR(20) NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    disc INT NOT NULL DEFAULT 0,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE,
    FOREIGN KEY (no_faktur) REFERENCES faktur(no_faktur) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- DATA UJI (5 baris master data + 2 baris transaksi)
-- =====================================================

-- Master Data Perusahaan (2 baris)
INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp, fax, no_izin, email, website) VALUES
('APOTEK Demo', 'Tangerang , Kab. Tangerang', '08125437845', '021-5551235', '503/00686/DPM-PTSP/kes/XII/2018', 'support@vmedis.com', 'vmedis.com'),
('PT Maju Sejahtera', 'Jl. Sudirman No. 45, Jakarta', '021-7778899', '021-7778890', '503/00999/DPM-PTSP/kes/I/2019', 'info@majusejahtera.com', 'majusejahtera.com');

-- Master Data Customer (2 baris)
INSERT INTO customer (nama_customer, perusahaan_cust, alamat, no_telp) VALUES
('Firman Syah', 'Klinik Sehat', 'Jl. Tambak medokan ayu 3c No 23', '0821213445570'),
('Siti Aminah', 'RS Harapan', 'Jl. Mawar No. 12, Jakarta', '081299998888');

-- Master Data Produk (5 baris)
INSERT INTO produk (nama_produk, price, jenis, stock, satuan, batch_ed) VALUES
('Bodrex Flu', 1000.00, 'Obat', 100, 'Ampul', '(ED 2021-05-10)'),
('VITAMIN C 50 MG KF 10 TABLET', 2500.00, 'Obat', 80, 'Strip', 'J0010201 (ED 2021-09-30)'),
('Paracetamol Ekstra 20mg', 12000.00, 'Obat', 50, 'Pcs', 'A1 (ED 2022-04-07)'),
('Amoxicillin 500mg', 8500.00, 'Obat', 60, 'Tablet', 'B2 (ED 2023-12-31)'),
('Betadine Solution 60ml', 35000.00, 'Obat', 30, 'Botol', 'C3 (ED 2024-06-30)');

-- Transaksi Faktur (2 baris)
INSERT INTO faktur (no_faktur, tgl_faktur, due_date, metode_bayar, ppn, dp, grand_total, user, id_customer, id_perusahaan) VALUES
('PJ2110070001', '2021-10-07', '2021-10-14', 'TUNAI', 6950.00, 0, 76450.00, 'afif (taufiq rohman)', 1, 1),
('PJ2110080002', '2021-10-08', '2021-10-15', 'TRANSFER', 14350.00, 50000.00, 107850.00, 'Kasir2', 2, 1);

-- Detail Faktur Transaksi 1
INSERT INTO detail_faktur (id_produk, no_faktur, qty, price, disc) VALUES
(1, 'PJ2110070001', 2, 1000.00, 0),
(2, 'PJ2110070001', 3, 2500.00, 0),
(3, 'PJ2110070001', 5, 12000.00, 0);

-- Detail Faktur Transaksi 2
INSERT INTO detail_faktur (id_produk, no_faktur, qty, price, disc) VALUES
(4, 'PJ2110080002', 4, 8500.00, 0),
(5, 'PJ2110080002', 2, 35000.00, 0);

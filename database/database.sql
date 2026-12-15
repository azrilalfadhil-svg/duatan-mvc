-- =========================================================
-- DATABASE BARU DUATAN GUEST HOUSE
-- MySQL / MariaDB (Laragon). Aman dijalankan berulang:
-- database lama dihapus total lalu dibuat ulang dari nol.
-- Login: admin / admin123
-- =========================================================

DROP DATABASE IF EXISTS db_duatan_guest_house;
CREATE DATABASE db_duatan_guest_house
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE db_duatan_guest_house;

-- 2. TABEL TIPE_KAMAR
CREATE TABLE tipe_kamar (
    id_tipe VARCHAR(10) PRIMARY KEY,
    nama_tipe VARCHAR(100) NOT NULL,
    fasilitas_kamar TEXT,
    harga_standar DECIMAL(12,2) NOT NULL,
    gambar VARCHAR(255)
) ENGINE=InnoDB;

-- 3. TABEL KAMAR
CREATE TABLE kamar (
    id_kamar VARCHAR(10) PRIMARY KEY,
    id_tipe VARCHAR(10) NOT NULL,
    nomor_kamar VARCHAR(10) NOT NULL UNIQUE,
    harga_sewa DECIMAL(12,2) NOT NULL,

    CONSTRAINT fk_kamar_tipe
        FOREIGN KEY (id_tipe)
        REFERENCES tipe_kamar(id_tipe)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. TABEL PENYEWA
CREATE TABLE penyewa (
    id_penyewa VARCHAR(10) PRIMARY KEY,
    nama_penyewa VARCHAR(100) NOT NULL,
    jenis_penyewa VARCHAR(50),
    jenis_kelamin ENUM('L','P') NULL,
    no_hp VARCHAR(20),
    no_identitas VARCHAR(30) UNIQUE
) ENGINE=InnoDB;

-- 5. TABEL ADMIN
CREATE TABLE admin (
    id_admin VARCHAR(10) PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- 6. TABEL SEWA
CREATE TABLE sewa (
    id_sewa VARCHAR(15) PRIMARY KEY,
    id_kamar VARCHAR(10) NOT NULL,
    id_penyewa VARCHAR(10) NOT NULL,
    tgl_masuk DATE NOT NULL,
    tgl_keluar DATE NULL,

    CONSTRAINT fk_sewa_kamar
        FOREIGN KEY (id_kamar)
        REFERENCES kamar(id_kamar)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_sewa_penyewa
        FOREIGN KEY (id_penyewa)
        REFERENCES penyewa(id_penyewa)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 7. TABEL PEMBAYARAN
CREATE TABLE pembayaran (
    id_pembayaran VARCHAR(15) PRIMARY KEY,
    id_sewa VARCHAR(15) NOT NULL,
    id_admin VARCHAR(10) NULL,
    tgl_bayar DATETIME DEFAULT CURRENT_TIMESTAMP,
    jumlah_bayar DECIMAL(12,2) NOT NULL,
    jenis_pembayaran ENUM('DP', 'Pelunasan') NOT NULL,
    status ENUM('Pending', 'Terverifikasi', 'Ditolak')
        NOT NULL DEFAULT 'Pending',
    bukti_transfer VARCHAR(255),

    CONSTRAINT fk_pembayaran_sewa
        FOREIGN KEY (id_sewa)
        REFERENCES sewa(id_sewa)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_pembayaran_admin
        FOREIGN KEY (id_admin)
        REFERENCES admin(id_admin)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- =========================================================
-- 8. CONTOH DATA TIPE KAMAR
INSERT INTO tipe_kamar (id_tipe, nama_tipe, fasilitas_kamar, harga_standar, gambar) VALUES
('TP001', 'Tipe 1', 'Kasur, TV, meja kerja, AC', 2000000, 'tipe1.jpg'),
('TP002', 'Tipe 2', 'Kasur, TV, meja kerja, AC, sofa', 2500000, 'tipe2.jpg'),
('TP003', 'Tipe 3', 'Kasur, TV, meja kerja, AC, sofa, dapur', 3000000, 'tipe3.jpg');

-- 9. CONTOH DATA KAMAR (33 kamar)
INSERT INTO kamar (id_kamar, id_tipe, nomor_kamar, harga_sewa) VALUES
('K001', 'TP001', '1', 2200000),
('K002', 'TP001', '2', 2200000),
('K003', 'TP001', '3', 2200000),
('K004', 'TP001', '4', 2200000),
('K005', 'TP001', '5', 2000000),
('K006', 'TP001', '6', 2000000),
('K007', 'TP001', '7', 2000000),
('K008', 'TP001', '8', 2000000),
('K009', 'TP001', '9', 2000000),
('K010', 'TP001', '10', 2000000),
('K011', 'TP002', '11', 2500000),
('K012', 'TP002', '12', 2500000),
('K013', 'TP003', '14', 3000000),
('K014', 'TP003', '15', 3000000),
('K015', 'TP002', '16', 2700000),
('K016', 'TP001', '17', 2000000),
('K017', 'TP001', '18', 2300000),
('K018', 'TP002', '19', 2500000),
('K019', 'TP002', '20', 2700000),
('K020', 'TP001', '21', 2000000),
('K021', 'TP001', '22', 2200000),
('K022', 'TP002', '23', 2700000),
('K023', 'TP002', '24', 2500000),
('K024', 'TP003', '25', 3000000),
('K025', 'TP003', '26', 3000000),
('K026', 'TP003', '27', 2800000),
('K027', 'TP003', '28', 3000000),
('K028', 'TP003', '29', 3000000),
('K029', 'TP003', '30', 3300000),
('K030', 'TP003', '31', 3500000),
('K031', 'TP001', 'A-1', 2300000),
('K032', 'TP001', 'A-2', 2300000),
('K033', 'TP002', 'A-3', 2400000);

-- 10. CONTOH DATA PENYEWA
INSERT INTO penyewa (id_penyewa, nama_penyewa, jenis_penyewa, no_hp, no_identitas) VALUES
('P001', 'Rian', 'Perorangan', '081200000001', '6471000000000001'),
('P002', 'Brian', 'Perorangan', '081200000002', '6471000000000002'),
('P003', 'Farah', 'Perorangan', '081200000003', '6471000000000003');

-- 11. DATA ADMIN (username: admin, password: admin123)
INSERT INTO admin (id_admin, username, password, nama_lengkap) VALUES
('ADM001', 'admin', '$2y$10$2oTIcVM8WOMdZWB//QtVq.Pv1TydMrvAXxh9YOyQPlGbou0nZwSgy', 'Administrator');

-- 12. CONTOH DATA SEWA
INSERT INTO sewa (id_sewa, id_kamar, id_penyewa, tgl_masuk, tgl_keluar) VALUES
('SW001', 'K001', 'P001', '2026-11-20', NULL),
('SW002', 'K002', 'P002', '2026-12-01', NULL),
('SW003', 'K005', 'P003', '2026-12-05', NULL);

-- 13. CONTOH DATA PEMBAYARAN
INSERT INTO pembayaran (id_pembayaran, id_sewa, id_admin, tgl_bayar, jumlah_bayar, jenis_pembayaran, status, bukti_transfer) VALUES
('PB001', 'SW001', NULL, '2026-12-14 10:00:00', 2200000, 'Pelunasan', 'Pending', 'bukti1.jpg'),
('PB002', 'SW002', NULL, '2026-12-01 09:00:00', 2200000, 'Pelunasan', 'Pending', 'bukti2.jpg'),
('PB003', 'SW003', 'ADM001', '2026-12-05 11:00:00', 2000000, 'Pelunasan', 'Terverifikasi', 'bukti3.jpg');

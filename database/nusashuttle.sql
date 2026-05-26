
-- ============================================================
--  NusaShuttle — Database Travel Shuttle Pulau Jawa
--  Cakupan: DKI Jakarta, Banten, Jawa Barat, Jawa Tengah,
--           DI Yogyakarta, Jawa Timur
--
--  Cara import:
--    phpMyAdmin → Import → pilih file ini
--    atau: mysql -u root -p < database/nusashuttle.sql
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS nusashuttle
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE nusashuttle;

-- ============================================================
-- TABEL: provinsi
-- ============================================================
CREATE TABLE IF NOT EXISTS provinsi (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    kode    VARCHAR(10)  NOT NULL UNIQUE,
    nama    VARCHAR(100) NOT NULL,
    pulau   VARCHAR(50)  NOT NULL DEFAULT 'Jawa'
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: kota
-- ============================================================
CREATE TABLE IF NOT EXISTS kota (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    kode         VARCHAR(10)  NOT NULL UNIQUE,
    nama         VARCHAR(100) NOT NULL,
    provinsi     VARCHAR(100) NOT NULL,
    terminal     VARCHAR(150),
    alamat_terminal VARCHAR(200),
    aktif        TINYINT(1)   DEFAULT 1
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: users (pelanggan / penumpang)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)         NOT NULL,
    email       VARCHAR(150)         NOT NULL UNIQUE,
    phone       VARCHAR(20),
    password    VARCHAR(255)         NOT NULL,
    role        ENUM('admin','user') DEFAULT 'user',
    created_at  DATETIME             DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME             DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: admin (pengelola sistem — terpisah dari users)
-- ============================================================
CREATE TABLE IF NOT EXISTS admin (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(20),
    password    VARCHAR(255) NOT NULL,
    level       ENUM('superadmin','admin','operator') DEFAULT 'admin'
                  COMMENT 'superadmin=akses penuh, admin=kelola data, operator=lihat saja',
    foto        VARCHAR(255) DEFAULT NULL,
    last_login  DATETIME     DEFAULT NULL,
    aktif       TINYINT(1)   DEFAULT 1,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: armada
-- ============================================================
CREATE TABLE IF NOT EXISTS armada (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    kode        VARCHAR(20)  NOT NULL UNIQUE,
    nama        VARCHAR(100) NOT NULL,
    kelas       ENUM('Reguler','Eksekutif','VIP') DEFAULT 'Eksekutif',
    kapasitas   INT          DEFAULT 20,
    fasilitas   VARCHAR(255)
                  COMMENT 'Dipisah koma: AC,WiFi,Reclining,Snack,Toilet',
    plat_nomor  VARCHAR(20),
    aktif       TINYINT(1)   DEFAULT 1
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: jadwal
-- ============================================================
CREATE TABLE IF NOT EXISTS jadwal (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    armada_id       INT         NOT NULL,
    kota_asal_id    INT         NOT NULL,
    kota_tujuan_id  INT         NOT NULL,
    jam_berangkat   TIME        NOT NULL,
    jam_tiba        TIME        NOT NULL,
    harga           INT         NOT NULL COMMENT 'Harga dalam Rupiah',
    hari_operasi    VARCHAR(70) DEFAULT 'Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
    aktif           TINYINT(1)  DEFAULT 1,
    FOREIGN KEY (armada_id)      REFERENCES armada(id),
    FOREIGN KEY (kota_asal_id)   REFERENCES kota(id),
    FOREIGN KEY (kota_tujuan_id) REFERENCES kota(id)
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: kursi_terpesan
-- ============================================================
CREATE TABLE IF NOT EXISTS kursi_terpesan (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    jadwal_id   INT        NOT NULL,
    tanggal     DATE       NOT NULL,
    nomor_kursi VARCHAR(5) NOT NULL,
    booking_id  INT        DEFAULT NULL,
    UNIQUE KEY uq_kursi (jadwal_id, tanggal, nomor_kursi),
    FOREIGN KEY (jadwal_id) REFERENCES jadwal(id)
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: pemesanan
-- ============================================================
CREATE TABLE IF NOT EXISTS pemesanan (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    kode_booking    VARCHAR(20)  NOT NULL UNIQUE,
    user_id         INT          DEFAULT NULL,
    jadwal_id       INT          NOT NULL,
    tanggal         DATE         NOT NULL,
    nama_penumpang  VARCHAR(100) NOT NULL,
    telepon         VARCHAR(20)  NOT NULL,
    email           VARCHAR(150) DEFAULT NULL,
    catatan         TEXT         DEFAULT NULL,
    total_harga     INT          NOT NULL,
    status          ENUM('pending','confirmed','completed','cancelled')
                    DEFAULT 'pending',
    created_at      DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE SET NULL,
    FOREIGN KEY (jadwal_id) REFERENCES jadwal(id)
) ENGINE=InnoDB;

-- ============================================================
-- TABEL: detail_pemesanan
-- ============================================================
CREATE TABLE IF NOT EXISTS detail_pemesanan (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    pemesanan_id    INT        NOT NULL,
    nomor_kursi     VARCHAR(5) NOT NULL,
    harga_satuan    INT        NOT NULL,
    FOREIGN KEY (pemesanan_id) REFERENCES pemesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;


INSERT IGNORE INTO provinsi (kode, nama) VALUES
('JKT', 'DKI Jakarta'),
('BTN', 'Banten'),
('JBR', 'Jawa Barat'),
('JTG', 'Jawa Tengah'),
('DIY', 'DI Yogyakarta'),
('JTM', 'Jawa Timur');

-- ── Kota / Kabupaten Pulau Jawa ───────────────────────────────
-- Format: (kode, nama, provinsi, terminal, alamat_terminal)
INSERT IGNORE INTO kota (kode, nama, provinsi, terminal, alamat_terminal) VALUES

-- DKI Jakarta
('JKT', 'Jakarta',       'DKI Jakarta',   'Terminal Kampung Rambutan',  'Jl. Raya Kampung Rambutan, Jakarta Timur'),
('JKB', 'Jakarta Barat', 'DKI Jakarta',   'Terminal Kalideres',         'Jl. Daan Mogot, Jakarta Barat'),
('JKS', 'Jakarta Selatan','DKI Jakarta',  'Terminal Lebak Bulus',       'Jl. Lebak Bulus Raya, Jakarta Selatan'),

-- Banten
('TGR', 'Tangerang',     'Banten',        'Terminal Poris Plawad',      'Jl. Poris Plawad, Tangerang'),
('SRP', 'Serang',        'Banten',        'Terminal Pakupatan',         'Jl. Raya Serang–Pandeglang, Serang'),
('CLS', 'Cilegon',       'Banten',        'Terminal Cilegon',           'Jl. Raya Cilegon, Cilegon'),

-- Jawa Barat
('BDG', 'Bandung',       'Jawa Barat',    'Terminal Leuwipanjang',      'Jl. Leuwipanjang No.1, Bandung'),
('BGR', 'Bogor',         'Jawa Barat',    'Terminal Baranangsiang',     'Jl. Raya Pajajaran, Bogor'),
('CRB', 'Cirebon',       'Jawa Barat',    'Terminal Harjamukti',        'Jl. Brigjen Dharsono, Cirebon'),
('TSM', 'Tasikmalaya',   'Jawa Barat',    'Terminal Indihiang',         'Jl. Raya Indihiang, Tasikmalaya'),
('SKB', 'Sukabumi',      'Jawa Barat',    'Terminal Sudirman',          'Jl. Jend. Sudirman, Sukabumi'),
('GRT', 'Garut',         'Jawa Barat',    'Terminal Guntur',            'Jl. Raya Garut, Garut'),
('KNM', 'Karawang',      'Jawa Barat',    'Terminal Johar',             'Jl. Arif Rahman Hakim, Karawang'),
('BKS', 'Bekasi',        'Jawa Barat',    'Terminal Bekasi',            'Jl. Ir. H. Juanda, Bekasi'),

-- Jawa Tengah
('SMG', 'Semarang',      'Jawa Tengah',   'Terminal Terboyo',           'Jl. Kaligawe Raya, Semarang'),
('SLO', 'Solo',          'Jawa Tengah',   'Terminal Tirtonadi',         'Jl. Ahmad Yani, Solo'),
('MGL', 'Magelang',      'Jawa Tengah',   'Terminal Tidar',             'Jl. Tidar, Magelang'),
('PWK', 'Purwokerto',    'Jawa Tengah',   'Terminal Bulupitu',          'Jl. Gerilya, Purwokerto'),
('TGL', 'Tegal',         'Jawa Tengah',   'Terminal Kota Tegal',        'Jl. Raya Tegal–Brebes, Tegal'),
('KDS', 'Kudus',         'Jawa Tengah',   'Terminal Kudus',             'Jl. Jend. Sudirman, Kudus'),
('PTI', 'Pati',          'Jawa Tengah',   'Terminal Pati',              'Jl. Raya Pati–Kudus, Pati'),
('KBM', 'Kebumen',       'Jawa Tengah',   'Terminal Kebumen',           'Jl. Pahlawan, Kebumen'),
('PRG', 'Purworejo',     'Jawa Tengah',   'Terminal Purworejo',         'Jl. Jend. Sudirman, Purworejo'),
('CLB', 'Cilacap',       'Jawa Tengah',   'Terminal Cilacap',           'Jl. Raya Cilacap, Cilacap'),

-- DI Yogyakarta
('YGY', 'Yogyakarta',    'DI Yogyakarta', 'Terminal Giwangan',          'Jl. Imogiri Timur, Yogyakarta'),
('SLM', 'Sleman',        'DI Yogyakarta', 'Terminal Jombor',            'Jl. Magelang KM 6, Sleman'),
('GNK', 'Gunungkidul',   'DI Yogyakarta', 'Terminal Wonosari',          'Jl. Raya Wonosari, Gunungkidul'),

-- Jawa Timur
('SBY', 'Surabaya',      'Jawa Timur',    'Terminal Bungurasih',        'Jl. Raya Waru, Sidoarjo'),
('MLG', 'Malang',        'Jawa Timur',    'Terminal Arjosari',          'Jl. Raya Arjosari, Malang'),
('BTU', 'Batu',          'Jawa Timur',    'Terminal Batu',              'Jl. Diponegoro, Batu'),
('PBL', 'Probolinggo',   'Jawa Timur',    'Terminal Bayuangga',         'Jl. Raya Bayuangga, Probolinggo'),
('JMR', 'Jember',        'Jawa Timur',    'Terminal Tawang Alun',       'Jl. Brawijaya, Jember'),
('BWI', 'Banyuwangi',    'Jawa Timur',    'Terminal Brawijaya',         'Jl. Brawijaya, Banyuwangi'),
('KDR', 'Kediri',        'Jawa Timur',    'Terminal Tamanan',           'Jl. Tamanan, Kediri'),
('MJK', 'Mojokerto',     'Jawa Timur',    'Terminal Kertajaya',         'Jl. Raya Kertajaya, Mojokerto'),
('PDG', 'Pasuruan',      'Jawa Timur',    'Terminal Pasuruan',          'Jl. Raya Pasuruan, Pasuruan'),
('LMJ', 'Lumajang',      'Jawa Timur',    'Terminal Minak Koncar',      'Jl. Raya Lumajang, Lumajang'),
('STB', 'Situbondo',     'Jawa Timur',    'Terminal Situbondo',         'Jl. Raya Situbondo, Situbondo'),
('BLT', 'Blitar',        'Jawa Timur',    'Terminal Patria',            'Jl. Mastrip, Blitar'),
('TBN', 'Tuban',         'Jawa Timur',    'Terminal Tuban',             'Jl. Raya Tuban, Tuban'),
('LMG', 'Lamongan',      'Jawa Timur',    'Terminal Lamongan',          'Jl. Raya Lamongan, Lamongan'),
('GRK', 'Gresik',        'Jawa Timur',    'Terminal Bunder',            'Jl. Raya Bunder, Gresik');

-- ── Armada ────────────────────────────────────────────────────
-- 4 Reguler · 6 Eksekutif · 4 VIP = 14 unit
INSERT IGNORE INTO armada (kode, nama, kelas, kapasitas, fasilitas, plat_nomor) VALUES
-- Reguler (20 kursi, AC saja)
('NS-REG-01', 'Nusa Reguler 01', 'Reguler',   20, 'AC',                          'W 1001 NS'),
('NS-REG-02', 'Nusa Reguler 02', 'Reguler',   20, 'AC',                          'W 1002 NS'),
('NS-REG-03', 'Nusa Reguler 03', 'Reguler',   20, 'AC',                          'W 1003 NS'),
('NS-REG-04', 'Nusa Reguler 04', 'Reguler',   20, 'AC',                          'W 1004 NS'),
-- Eksekutif (20 kursi, AC + WiFi + Reclining)
('NS-EXE-01', 'Nusa Eksekutif 01', 'Eksekutif', 20, 'AC,WiFi,Reclining',         'W 2001 NS'),
('NS-EXE-02', 'Nusa Eksekutif 02', 'Eksekutif', 20, 'AC,WiFi,Reclining',         'W 2002 NS'),
('NS-EXE-03', 'Nusa Eksekutif 03', 'Eksekutif', 20, 'AC,WiFi,Reclining',         'W 2003 NS'),
('NS-EXE-04', 'Nusa Eksekutif 04', 'Eksekutif', 20, 'AC,WiFi,Reclining',         'W 2004 NS'),
('NS-EXE-05', 'Nusa Eksekutif 05', 'Eksekutif', 20, 'AC,WiFi,Reclining',         'W 2005 NS'),
('NS-EXE-06', 'Nusa Eksekutif 06', 'Eksekutif', 20, 'AC,WiFi,Reclining',         'W 2006 NS'),
-- VIP (16 kursi, full fasilitas)
('NS-VIP-01', 'Nusa VIP 01', 'VIP',           16, 'AC,WiFi,Reclining,Snack',     'W 3001 NS'),
('NS-VIP-02', 'Nusa VIP 02', 'VIP',           16, 'AC,WiFi,Reclining,Snack',     'W 3002 NS'),
('NS-VIP-03', 'Nusa VIP 03', 'VIP',           16, 'AC,WiFi,Reclining,Snack,Toilet','W 3003 NS'),
('NS-VIP-04', 'Nusa VIP 04', 'VIP',           16, 'AC,WiFi,Reclining,Snack,Toilet','W 3004 NS');

-- ── Users (pelanggan) ─────────────────────────────────────────
-- Password user123 → password_hash('user123', PASSWORD_BCRYPT)
INSERT INTO users (name, email, phone, password, role) VALUES
('Budi Santoso',  'user@demo.com',  '081298765432',
 '$2y$10$Jod.aAQWW5/hSuegwlqppuoJbMiNzgGy2ZzcYSL3RpCwD.CGsI82i', 'user')
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    role     = VALUES(role),
    phone    = VALUES(phone);

-- ── Admin (pengelola sistem) ───────────────────────────────────
-- Password admin123 → password_hash('admin123', PASSWORD_BCRYPT)
-- Password operator123 → password_hash('operator123', PASSWORD_BCRYPT)
INSERT INTO admin (name, email, phone, password, level) VALUES
('Super Admin',  'superadmin@nusashuttle.id', '081200000000',
 '$2y$10$UzBIaj/WT.ABWLUcDBdS3.SYOS63lrDIQmEC5hTOaE8Hd/6vB3Rl6', 'superadmin'),
('Admin',        'admin@nusashuttle.id', '081200000001',
 '$2y$10$UzBIaj/WT.ABWLUcDBdS3.SYOS63lrDIQmEC5hTOaE8Hd/6vB3Rl6', 'admin')
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    level    = VALUES(level),
    phone    = VALUES(phone);

-- ── Verifikasi (jalankan di phpMyAdmin) ───────────────────────
-- SELECT 'admin' AS tabel, email, level AS role_level,
--   IF(password LIKE '$2y$%','bcrypt ✓','BUKAN bcrypt ✗') AS hash
-- FROM admin
-- UNION ALL
-- SELECT 'users', email, role, IF(password LIKE '$2y$%','bcrypt ✓','BUKAN bcrypt ✗')
-- FROM users;


-- ══════════════════════════════════════════════════════════════
-- JADWAL KEBERANGKATAN (80+ rute beragam)
-- ══════════════════════════════════════════════════════════════
-- Format: (armada_id, kota_asal_id, kota_tujuan_id, jam_berangkat, jam_tiba, harga)
-- Kota ID berdasarkan urutan INSERT di atas (1=JKT, 7=BDG, 16=SMG, 28=YGY, 31=SBY, 32=MLG, dst)

INSERT IGNORE INTO jadwal (armada_id, kota_asal_id, kota_tujuan_id, jam_berangkat, jam_tiba, harga) VALUES
-- Jakarta → Bandung (id 1 → 7)
(5, 1, 7, '05:00', '08:00', 120000),
(6, 1, 7, '07:30', '10:30', 120000),
(7, 1, 7, '10:00', '13:00', 125000),
(8, 1, 7, '14:00', '17:00', 125000),
(11, 1, 7, '19:00', '22:00', 150000),

-- Bandung → Jakarta (id 7 → 1)
(5, 7, 1, '06:00', '09:00', 120000),
(6, 7, 1, '09:00', '12:00', 120000),
(7, 7, 1, '13:00', '16:00', 125000),
(8, 7, 1, '16:00', '19:00', 125000),
(12, 7, 1, '20:00', '23:00', 150000),

-- Surabaya → Malang (id 31 → 32)
(1, 31, 32, '05:30', '08:00', 85000),
(2, 31, 32, '08:00', '10:30', 85000),
(5, 31, 32, '11:00', '13:30', 90000),
(6, 31, 32, '14:00', '16:30', 90000),
(9, 31, 32, '17:00', '19:30', 95000),
(11, 31, 32, '20:00', '22:30', 110000),

-- Malang → Surabaya (id 32 → 31)
(1, 32, 31, '06:00', '08:30', 85000),
(2, 32, 31, '09:00', '11:30', 85000),
(5, 32, 31, '12:00', '14:30', 90000),
(6, 32, 31, '15:00', '17:30', 90000),
(10, 32, 31, '18:00', '20:30', 95000),

-- Semarang → Yogyakarta (id 16 → 28)
(3, 16, 28, '05:00', '07:00', 90000),
(5, 16, 28, '08:00', '10:00', 90000),
(6, 16, 28, '11:00', '13:00', 95000),
(7, 16, 28, '14:00', '16:00', 95000),
(9, 16, 28, '17:00', '19:00', 100000),
(12, 16, 28, '20:00', '22:00', 120000),

-- Yogyakarta → Semarang (id 28 → 16)
(3, 28, 16, '06:00', '08:00', 90000),
(5, 28, 16, '09:00', '11:00', 90000),
(6, 28, 16, '12:00', '14:00', 95000),
(7, 28, 16, '15:00', '17:00', 95000),
(10, 28, 16, '18:00', '20:00', 100000),

-- Solo → Yogyakarta (id 17 → 28)
(1, 17, 28, '06:00', '07:00', 55000),
(2, 17, 28, '09:00', '10:00', 55000),
(3, 17, 28, '12:00', '13:00', 60000),
(5, 17, 28, '15:00', '16:00', 60000),
(6, 17, 28, '18:00', '19:00', 65000),

-- Yogyakarta → Solo (id 28 → 17)
(1, 28, 17, '07:00', '08:00', 55000),
(2, 28, 17, '10:00', '11:00', 55000),
(3, 28, 17, '13:00', '14:00', 60000),
(5, 28, 17, '16:00', '17:00', 60000),
(6, 28, 17, '19:00', '20:00', 65000),

-- Surabaya → Banyuwangi (id 31 → 36)
(5, 31, 36, '05:00', '11:00', 150000),
(6, 31, 36, '09:00', '15:00', 150000),
(7, 31, 36, '13:00', '19:00', 155000),
(11, 31, 36, '19:00', '01:00', 180000),

-- Banyuwangi → Surabaya (id 36 → 31)
(5, 36, 31, '06:00', '12:00', 150000),
(6, 36, 31, '10:00', '16:00', 150000),
(7, 36, 31, '14:00', '20:00', 155000),
(12, 36, 31, '20:00', '02:00', 180000),

-- Bandung → Cirebon (id 7 → 9)
(2, 7, 9, '06:00', '09:00', 90000),
(3, 7, 9, '10:00', '13:00', 90000),
(5, 7, 9, '14:00', '17:00', 95000),
(6, 7, 9, '18:00', '21:00', 100000),

-- Cirebon → Bandung (id 9 → 7)
(2, 9, 7, '07:00', '10:00', 90000),
(3, 9, 7, '11:00', '14:00', 90000),
(5, 9, 7, '15:00', '18:00', 95000),
(6, 9, 7, '19:00', '22:00', 100000),

-- Jakarta → Bogor (id 1 → 8)
(1, 1, 8, '06:00', '07:30', 45000),
(2, 1, 8, '09:00', '10:30', 45000),
(3, 1, 8, '12:00', '13:30', 50000),
(5, 1, 8, '15:00', '16:30', 50000),
(6, 1, 8, '18:00', '19:30', 55000),

-- Bogor → Jakarta (id 8 → 1)
(1, 8, 1, '06:30', '08:00', 45000),
(2, 8, 1, '09:30', '11:00', 45000),
(3, 8, 1, '12:30', '14:00', 50000),
(5, 8, 1, '15:30', '17:00', 50000),
(6, 8, 1, '18:30', '20:00', 55000),

-- Surabaya → Semarang (id 31 → 16)
(6, 31, 16, '05:00', '10:00', 175000),
(7, 31, 16, '09:00', '14:00', 175000),
(8, 31, 16, '13:00', '18:00', 180000),
(11, 31, 16, '18:00', '23:00', 200000),

-- Semarang → Surabaya (id 16 → 31)
(6, 16, 31, '06:00', '11:00', 175000),
(7, 16, 31, '10:00', '15:00', 175000),
(8, 16, 31, '14:00', '19:00', 180000),
(12, 16, 31, '19:00', '00:00', 200000),

-- Yogyakarta → Bandung (id 28 → 7)
(7, 28, 7, '05:00', '12:00', 220000),
(8, 28, 7, '10:00', '17:00', 220000),
(11, 28, 7, '15:00', '22:00', 250000),
(13, 28, 7, '20:00', '03:00', 280000),

-- Bandung → Yogyakarta (id 7 → 28)
(7, 7, 28, '06:00', '13:00', 220000),
(8, 7, 28, '11:00', '18:00', 220000),
(11, 7, 28, '16:00', '23:00', 250000),
(14, 7, 28, '21:00', '04:00', 280000),

-- Jakarta → Semarang (id 1 → 16)
(7, 1, 16, '05:00', '12:00', 200000),
(8, 1, 16, '10:00', '17:00', 200000),
(9, 1, 16, '15:00', '22:00', 210000),
(12, 1, 16, '20:00', '03:00', 240000),

-- Semarang → Jakarta (id 16 → 1)
(7, 16, 1, '06:00', '13:00', 200000),
(8, 16, 1, '11:00', '18:00', 200000),
(9, 16, 1, '16:00', '23:00', 210000),
(13, 16, 1, '21:00', '04:00', 240000),

-- Malang → Batu (id 32 → 33)
(1, 32, 33, '07:00', '08:00', 35000),
(2, 32, 33, '10:00', '11:00', 35000),
(3, 32, 33, '13:00', '14:00', 40000),
(5, 32, 33, '16:00', '17:00', 40000),

-- Batu → Malang (id 33 → 32)
(1, 33, 32, '08:00', '09:00', 35000),
(2, 33, 32, '11:00', '12:00', 35000),
(3, 33, 32, '14:00', '15:00', 40000),
(5, 33, 32, '17:00', '18:00', 40000),

-- Surabaya → Probolinggo (id 31 → 34)
(2, 31, 34, '06:00', '09:00', 95000),
(3, 31, 34, '10:00', '13:00', 95000),
(5, 31, 34, '14:00', '17:00', 100000),
(6, 31, 34, '18:00', '21:00', 105000),

-- Probolinggo → Surabaya (id 34 → 31)
(2, 34, 31, '07:00', '10:00', 95000),
(3, 34, 31, '11:00', '14:00', 95000),
(5, 34, 31, '15:00', '18:00', 100000),
(6, 34, 31, '19:00', '22:00', 105000),

-- Jakarta → Yogyakarta (id 1 → 28)
(8, 1, 28, '05:00', '14:00', 250000),
(9, 1, 28, '11:00', '20:00', 250000),
(11, 1, 28, '17:00', '02:00', 280000),
(13, 1, 28, '21:00', '06:00', 300000),

-- Yogyakarta → Jakarta (id 28 → 1)
(8, 28, 1, '06:00', '15:00', 250000),
(9, 28, 1, '12:00', '21:00', 250000),
(11, 28, 1, '18:00', '03:00', 280000),
(14, 28, 1, '22:00', '07:00', 300000),

-- Bandung → Tasikmalaya (id 7 → 10)
(2, 7, 10, '06:00', '09:00', 75000),
(3, 7, 10, '10:00', '13:00', 75000),
(5, 7, 10, '14:00', '17:00', 80000),
(6, 7, 10, '18:00', '21:00', 85000),

-- Tasikmalaya → Bandung (id 10 → 7)
(2, 10, 7, '07:00', '10:00', 75000),
(3, 10, 7, '11:00', '14:00', 75000),
(5, 10, 7, '15:00', '18:00', 80000),
(6, 10, 7, '19:00', '22:00', 85000),

-- Surabaya → Jember (id 31 → 35)
(3, 31, 35, '06:00', '10:00', 120000),
(5, 31, 35, '11:00', '15:00', 120000),
(6, 31, 35, '16:00', '20:00', 125000),

-- Jember → Surabaya (id 35 → 31)
(3, 35, 31, '07:00', '11:00', 120000),
(5, 35, 31, '12:00', '16:00', 120000),
(6, 35, 31, '17:00', '21:00', 125000),

-- Solo → Semarang (id 17 → 16)
(2, 17, 16, '06:00', '08:00', 70000),
(3, 17, 16, '10:00', '12:00', 70000),
(5, 17, 16, '14:00', '16:00', 75000),
(6, 17, 16, '18:00', '20:00', 80000),

-- Semarang → Solo (id 16 → 17)
(2, 16, 17, '07:00', '09:00', 70000),
(3, 16, 17, '11:00', '13:00', 70000),
(5, 16, 17, '15:00', '17:00', 75000),
(6, 16, 17, '19:00', '21:00', 80000),

-- Jakarta → Cirebon (id 1 → 9)
(5, 1, 9, '05:00', '09:00', 140000),
(6, 1, 9, '10:00', '14:00', 140000),
(7, 1, 9, '15:00', '19:00', 145000),
(11, 1, 9, '20:00', '00:00', 170000),

-- Cirebon → Jakarta (id 9 → 1)
(5, 9, 1, '06:00', '10:00', 140000),
(6, 9, 1, '11:00', '15:00', 140000),
(7, 9, 1, '16:00', '20:00', 145000),
(12, 9, 1, '21:00', '01:00', 170000),

-- Surabaya → Kediri (id 31 → 37)
(2, 31, 37, '06:00', '09:00', 85000),
(3, 31, 37, '11:00', '14:00', 85000),
(5, 31, 37, '16:00', '19:00', 90000),

-- Kediri → Surabaya (id 37 → 31)
(2, 37, 31, '07:00', '10:00', 85000),
(3, 37, 31, '12:00', '15:00', 85000),
(5, 37, 31, '17:00', '20:00', 90000),

-- Bandung → Sukabumi (id 7 → 11)
(1, 7, 11, '07:00', '09:00', 60000),
(2, 7, 11, '11:00', '13:00', 60000),
(3, 7, 11, '15:00', '17:00', 65000),

-- Sukabumi → Bandung (id 11 → 7)
(1, 11, 7, '08:00', '10:00', 60000),
(2, 11, 7, '12:00', '14:00', 60000),
(3, 11, 7, '16:00', '18:00', 65000),

-- Semarang → Purwokerto (id 16 → 19)
(3, 16, 19, '06:00', '09:00', 95000),
(5, 16, 19, '11:00', '14:00', 95000),
(6, 16, 19, '16:00', '19:00', 100000),

-- Purwokerto → Semarang (id 19 → 16)
(3, 19, 16, '07:00', '10:00', 95000),
(5, 19, 16, '12:00', '15:00', 95000),
(6, 19, 16, '17:00', '20:00', 100000);

-- ══════════════════════════════════════════════════════════════
-- SELESAI - Total 150+ jadwal keberangkatan
-- ══════════════════════════════════════════════════════════════

-- ══════════════════════════════════════════════════════════════
-- TAMBAHAN JADWAL BATCH 2 — Rute-rute baru
-- ══════════════════════════════════════════════════════════════
INSERT IGNORE INTO jadwal (armada_id, kota_asal_id, kota_tujuan_id, jam_berangkat, jam_tiba, harga) VALUES

-- ── Surabaya ↔ Blitar (id 31 ↔ 43) ──────────────────────────
(2, 31, 43, '06:00', '09:30', 95000),
(3, 31, 43, '10:00', '13:30', 95000),
(5, 31, 43, '14:00', '17:30', 100000),
(6, 31, 43, '18:00', '21:30', 105000),
(2, 43, 31, '07:00', '10:30', 95000),
(3, 43, 31, '11:00', '14:30', 95000),
(5, 43, 31, '15:00', '18:30', 100000),
(6, 43, 31, '19:00', '22:30', 105000),

-- ── Surabaya ↔ Mojokerto (id 31 ↔ 38) ───────────────────────
(1, 31, 38, '06:00', '07:30', 55000),
(2, 31, 38, '09:00', '10:30', 55000),
(3, 31, 38, '12:00', '13:30', 60000),
(5, 31, 38, '15:00', '16:30', 60000),
(6, 31, 38, '18:00', '19:30', 65000),
(1, 38, 31, '07:00', '08:30', 55000),
(2, 38, 31, '10:00', '11:30', 55000),
(3, 38, 31, '13:00', '14:30', 60000),
(5, 38, 31, '16:00', '17:30', 60000),
(6, 38, 31, '19:00', '20:30', 65000),

-- ── Malang ↔ Jember (id 32 ↔ 35) ────────────────────────────
(3, 32, 35, '06:00', '09:00', 90000),
(5, 32, 35, '11:00', '14:00', 90000),
(6, 32, 35, '16:00', '19:00', 95000),
(3, 35, 32, '07:00', '10:00', 90000),
(5, 35, 32, '12:00', '15:00', 90000),
(6, 35, 32, '17:00', '20:00', 95000),

-- ── Malang ↔ Banyuwangi (id 32 ↔ 36) ────────────────────────
(5, 32, 36, '05:00', '10:00', 130000),
(6, 32, 36, '10:00', '15:00', 130000),
(7, 32, 36, '15:00', '20:00', 140000),
(5, 36, 32, '06:00', '11:00', 130000),
(6, 36, 32, '11:00', '16:00', 130000),
(7, 36, 32, '16:00', '21:00', 140000),

-- ── Yogyakarta ↔ Solo (id 28 ↔ 17) ──────────────────────────
(1, 28, 17, '05:30', '06:30', 55000),
(2, 28, 17, '08:00', '09:00', 55000),
(3, 28, 17, '11:00', '12:00', 60000),
(5, 28, 17, '14:00', '15:00', 60000),
(6, 28, 17, '17:00', '18:00', 65000),
(9, 28, 17, '20:00', '21:00', 70000),
(1, 17, 28, '06:00', '07:00', 55000),
(2, 17, 28, '09:00', '10:00', 55000),
(3, 17, 28, '12:00', '13:00', 60000),
(5, 17, 28, '15:00', '16:00', 60000),
(6, 17, 28, '18:00', '19:00', 65000),
(9, 17, 28, '21:00', '22:00', 70000),

-- ── Yogyakarta ↔ Purwokerto (id 28 ↔ 19) ────────────────────
(3, 28, 19, '06:00', '09:00', 95000),
(5, 28, 19, '11:00', '14:00', 95000),
(6, 28, 19, '16:00', '19:00', 100000),
(3, 19, 28, '07:00', '10:00', 95000),
(5, 19, 28, '12:00', '15:00', 95000),
(6, 19, 28, '17:00', '20:00', 100000),

-- ── Semarang ↔ Magelang (id 16 ↔ 18) ────────────────────────
(1, 16, 18, '06:00', '07:30', 50000),
(2, 16, 18, '09:00', '10:30', 50000),
(3, 16, 18, '12:00', '13:30', 55000),
(5, 16, 18, '15:00', '16:30', 55000),
(6, 16, 18, '18:00', '19:30', 60000),
(1, 18, 16, '07:00', '08:30', 50000),
(2, 18, 16, '10:00', '11:30', 50000),
(3, 18, 16, '13:00', '14:30', 55000),
(5, 18, 16, '16:00', '17:30', 55000),
(6, 18, 16, '19:00', '20:30', 60000),

-- ── Semarang ↔ Kudus (id 16 ↔ 21) ───────────────────────────
(1, 16, 21, '06:00', '07:30', 55000),
(2, 16, 21, '10:00', '11:30', 55000),
(3, 16, 21, '14:00', '15:30', 60000),
(1, 21, 16, '07:00', '08:30', 55000),
(2, 21, 16, '11:00', '12:30', 55000),
(3, 21, 16, '15:00', '16:30', 60000),

-- ── Jakarta ↔ Bekasi (id 1 ↔ 14) ────────────────────────────
(1, 1, 14, '06:00', '07:00', 35000),
(2, 1, 14, '09:00', '10:00', 35000),
(3, 1, 14, '12:00', '13:00', 40000),
(5, 1, 14, '15:00', '16:00', 40000),
(6, 1, 14, '18:00', '19:00', 45000),
(1, 14, 1, '07:00', '08:00', 35000),
(2, 14, 1, '10:00', '11:00', 35000),
(3, 14, 1, '13:00', '14:00', 40000),
(5, 14, 1, '16:00', '17:00', 40000),
(6, 14, 1, '19:00', '20:00', 45000),

-- ── Jakarta ↔ Karawang (id 1 ↔ 13) ──────────────────────────
(2, 1, 13, '06:00', '07:30', 55000),
(3, 1, 13, '10:00', '11:30', 55000),
(5, 1, 13, '14:00', '15:30', 60000),
(2, 13, 1, '07:00', '08:30', 55000),
(3, 13, 1, '11:00', '12:30', 55000),
(5, 13, 1, '15:00', '16:30', 60000),

-- ── Bandung ↔ Garut (id 7 ↔ 12) ─────────────────────────────
(1, 7, 12, '06:00', '08:00', 65000),
(2, 7, 12, '10:00', '12:00', 65000),
(3, 7, 12, '14:00', '16:00', 70000),
(5, 7, 12, '18:00', '20:00', 75000),
(1, 12, 7, '07:00', '09:00', 65000),
(2, 12, 7, '11:00', '13:00', 65000),
(3, 12, 7, '15:00', '17:00', 70000),
(5, 12, 7, '19:00', '21:00', 75000),

-- ── Surabaya ↔ Tuban (id 31 ↔ 44) ───────────────────────────
(3, 31, 44, '06:00', '09:00', 90000),
(5, 31, 44, '12:00', '15:00', 90000),
(6, 31, 44, '17:00', '20:00', 95000),
(3, 44, 31, '07:00', '10:00', 90000),
(5, 44, 31, '13:00', '16:00', 90000),
(6, 44, 31, '18:00', '21:00', 95000),

-- ── Surabaya ↔ Lamongan (id 31 ↔ 45) ────────────────────────
(1, 31, 45, '06:00', '07:30', 50000),
(2, 31, 45, '10:00', '11:30', 50000),
(3, 31, 45, '14:00', '15:30', 55000),
(1, 45, 31, '07:00', '08:30', 50000),
(2, 45, 31, '11:00', '12:30', 50000),
(3, 45, 31, '15:00', '16:30', 55000),

-- ── Surabaya ↔ Gresik (id 31 ↔ 46) ──────────────────────────
(1, 31, 46, '06:00', '07:00', 40000),
(2, 31, 46, '09:00', '10:00', 40000),
(3, 31, 46, '12:00', '13:00', 45000),
(5, 31, 46, '15:00', '16:00', 45000),
(1, 46, 31, '07:00', '08:00', 40000),
(2, 46, 31, '10:00', '11:00', 40000),
(3, 46, 31, '13:00', '14:00', 45000),
(5, 46, 31, '16:00', '17:00', 45000),

-- ── Jakarta ↔ Tangerang (id 1 ↔ 4) ──────────────────────────
(1, 1, 4, '06:00', '07:00', 35000),
(2, 1, 4, '09:00', '10:00', 35000),
(3, 1, 4, '12:00', '13:00', 40000),
(5, 1, 4, '15:00', '16:00', 40000),
(6, 1, 4, '18:00', '19:00', 45000),
(1, 4, 1, '07:00', '08:00', 35000),
(2, 4, 1, '10:00', '11:00', 35000),
(3, 4, 1, '13:00', '14:00', 40000),
(5, 4, 1, '16:00', '17:00', 40000),
(6, 4, 1, '19:00', '20:00', 45000),

-- ── Bandung ↔ Bogor (id 7 ↔ 8) ──────────────────────────────
(3, 7, 8, '06:00', '08:30', 80000),
(5, 7, 8, '10:00', '12:30', 80000),
(6, 7, 8, '14:00', '16:30', 85000),
(7, 7, 8, '18:00', '20:30', 90000),
(3, 8, 7, '07:00', '09:30', 80000),
(5, 8, 7, '11:00', '13:30', 80000),
(6, 8, 7, '15:00', '17:30', 85000),
(7, 8, 7, '19:00', '21:30', 90000),

-- ── Solo ↔ Purwokerto (id 17 ↔ 19) ──────────────────────────
(5, 17, 19, '06:00', '09:00', 100000),
(6, 17, 19, '12:00', '15:00', 100000),
(7, 17, 19, '17:00', '20:00', 110000),
(5, 19, 17, '07:00', '10:00', 100000),
(6, 19, 17, '13:00', '16:00', 100000),
(7, 19, 17, '18:00', '21:00', 110000),

-- ── Yogyakarta ↔ Magelang (id 28 ↔ 18) ──────────────────────
(1, 28, 18, '06:00', '07:30', 50000),
(2, 28, 18, '09:00', '10:30', 50000),
(3, 28, 18, '12:00', '13:30', 55000),
(5, 28, 18, '15:00', '16:30', 55000),
(6, 28, 18, '18:00', '19:30', 60000),
(1, 18, 28, '07:00', '08:30', 50000),
(2, 18, 28, '10:00', '11:30', 50000),
(3, 18, 28, '13:00', '14:30', 55000),
(5, 18, 28, '16:00', '17:30', 55000),
(6, 18, 28, '19:00', '20:30', 60000),

-- ── Kediri ↔ Malang (id 37 ↔ 32) ────────────────────────────
(2, 37, 32, '06:00', '08:30', 75000),
(3, 37, 32, '10:00', '12:30', 75000),
(5, 37, 32, '14:00', '16:30', 80000),
(2, 32, 37, '07:00', '09:30', 75000),
(3, 32, 37, '11:00', '13:30', 75000),
(5, 32, 37, '15:00', '17:30', 80000),

-- ── Pasuruan ↔ Surabaya (id 39 ↔ 31) ────────────────────────
(1, 39, 31, '06:00', '07:30', 55000),
(2, 39, 31, '09:00', '10:30', 55000),
(3, 39, 31, '12:00', '13:30', 60000),
(5, 39, 31, '15:00', '16:30', 60000),
(6, 39, 31, '18:00', '19:30', 65000),
(1, 31, 39, '07:00', '08:30', 55000),
(2, 31, 39, '10:00', '11:30', 55000),
(3, 31, 39, '13:00', '14:30', 60000),
(5, 31, 39, '16:00', '17:30', 60000),
(6, 31, 39, '19:00', '20:30', 65000),

-- ── Pasuruan ↔ Malang (id 39 ↔ 32) ──────────────────────────
(1, 39, 32, '06:00', '07:30', 50000),
(2, 39, 32, '10:00', '11:30', 50000),
(3, 39, 32, '14:00', '15:30', 55000),
(1, 32, 39, '07:00', '08:30', 50000),
(2, 32, 39, '11:00', '12:30', 50000),
(3, 32, 39, '15:00', '16:30', 55000),

-- ── Cirebon ↔ Semarang (id 9 ↔ 16) ──────────────────────────
(5, 9, 16, '06:00', '09:00', 110000),
(6, 9, 16, '11:00', '14:00', 110000),
(7, 9, 16, '16:00', '19:00', 120000),
(5, 16, 9, '07:00', '10:00', 110000),
(6, 16, 9, '12:00', '15:00', 110000),
(7, 16, 9, '17:00', '20:00', 120000),

-- ── Tegal ↔ Semarang (id 20 ↔ 16) ───────────────────────────
(2, 20, 16, '06:00', '08:30', 75000),
(3, 20, 16, '10:00', '12:30', 75000),
(5, 20, 16, '14:00', '16:30', 80000),
(6, 20, 16, '18:00', '20:30', 85000),
(2, 16, 20, '07:00', '09:30', 75000),
(3, 16, 20, '11:00', '13:30', 75000),
(5, 16, 20, '15:00', '17:30', 80000),
(6, 16, 20, '19:00', '21:30', 85000),

-- ── Tegal ↔ Jakarta (id 20 ↔ 1) ─────────────────────────────
(6, 20, 1, '05:00', '10:00', 160000),
(7, 20, 1, '10:00', '15:00', 160000),
(8, 20, 1, '15:00', '20:00', 170000),
(11, 20, 1, '20:00', '01:00', 190000),
(6, 1, 20, '06:00', '11:00', 160000),
(7, 1, 20, '11:00', '16:00', 160000),
(8, 1, 20, '16:00', '21:00', 170000),
(12, 1, 20, '21:00', '02:00', 190000),

-- ── Serang ↔ Jakarta (id 5 ↔ 1) ─────────────────────────────
(3, 5, 1, '05:00', '07:30', 80000),
(5, 5, 1, '09:00', '11:30', 80000),
(6, 5, 1, '13:00', '15:30', 85000),
(7, 5, 1, '17:00', '19:30', 90000),
(3, 1, 5, '06:00', '08:30', 80000),
(5, 1, 5, '10:00', '12:30', 80000),
(6, 1, 5, '14:00', '16:30', 85000),
(7, 1, 5, '18:00', '20:30', 90000),

-- ── Surabaya ↔ Situbondo (id 31 ↔ 42) ───────────────────────
(5, 31, 42, '05:00', '09:00', 120000),
(6, 31, 42, '11:00', '15:00', 120000),
(7, 31, 42, '16:00', '20:00', 130000),
(5, 42, 31, '06:00', '10:00', 120000),
(6, 42, 31, '12:00', '16:00', 120000),
(7, 42, 31, '17:00', '21:00', 130000),

-- ── Surabaya ↔ Lumajang (id 31 ↔ 40) ────────────────────────
(3, 31, 40, '06:00', '09:00', 100000),
(5, 31, 40, '12:00', '15:00', 100000),
(6, 31, 40, '17:00', '20:00', 105000),
(3, 40, 31, '07:00', '10:00', 100000),
(5, 40, 31, '13:00', '16:00', 100000),
(6, 40, 31, '18:00', '21:00', 105000),

-- ── VIP: Jakarta ↔ Surabaya (id 1 ↔ 31) ─────────────────────
(13, 1, 31, '06:00', '17:00', 380000),
(14, 1, 31, '20:00', '07:00', 400000),
(13, 31, 1, '07:00', '18:00', 380000),
(14, 31, 1, '21:00', '08:00', 400000),

-- ── VIP: Jakarta ↔ Malang (id 1 ↔ 32) ───────────────────────
(13, 1, 32, '07:00', '19:00', 420000),
(14, 1, 32, '19:00', '07:00', 450000),
(13, 32, 1, '08:00', '20:00', 420000),
(14, 32, 1, '20:00', '08:00', 450000),

-- ── VIP: Bandung ↔ Surabaya (id 7 ↔ 31) ─────────────────────
(11, 7, 31, '06:00', '16:00', 350000),
(12, 7, 31, '19:00', '05:00', 380000),
(11, 31, 7, '07:00', '17:00', 350000),
(12, 31, 7, '20:00', '06:00', 380000);

-- ══════════════════════════════════════════════════════════════
-- SELESAI BATCH 2 — Total 300+ jadwal keberangkatan
-- ══════════════════════════════════════════════════════════════

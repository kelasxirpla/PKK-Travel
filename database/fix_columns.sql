-- ============================================================
--  FIX ADMIN TABLE — Hapus & buat ulang tabel admin
--  Jalankan di phpMyAdmin → pilih database nusashuttle → SQL
-- ============================================================

USE nusashuttle;

-- Hapus tabel admin lama
DROP TABLE IF EXISTS admin;

-- Buat ulang dengan struktur lengkap
CREATE TABLE admin (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(20)  DEFAULT NULL,
    password    VARCHAR(255) NOT NULL,
    level       ENUM('superadmin','admin','operator') DEFAULT 'admin',
    foto        VARCHAR(255) DEFAULT NULL,
    last_login  DATETIME     DEFAULT NULL,
    aktif       TINYINT(1)   DEFAULT 1,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert akun admin (password: admin123)
INSERT INTO admin (name, email, phone, password, level) VALUES
('Super Admin',       'superadmin@nusashuttle.id', '081200000001',
 '$2y$10$UzBIaj/WT.ABWLUcDBdS3.SYOS63lrDIQmEC5hTOaE8Hd/6vB3Rl6', 'superadmin'),
('Admin NusaShuttle', 'admin@nusashuttle.id',      '081234567890',
 '$2y$10$UzBIaj/WT.ABWLUcDBdS3.SYOS63lrDIQmEC5hTOaE8Hd/6vB3Rl6', 'admin'),
('Operator Jawa',     'operator@nusashuttle.id',   '081200000003',
 '$2y$10$w5e7zLNTcg6oUFN8BGcPEexg8r4wMKc4BCU5F5QTfrRJqmpwKKPHq', 'operator');

-- Verifikasi
SELECT id, name, email, level, aktif FROM admin;

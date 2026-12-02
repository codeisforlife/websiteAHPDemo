-- =====================================================
-- SPK Metode AHP - VERSI DEMO (FREE) by SUKIDEV
-- Studi kasus: Pemilihan Ponsel Terbaik
-- Import file ini lewat phpMyAdmin
-- =====================================================

CREATE DATABASE IF NOT EXISTS spk_ahp_demo;
USE spk_ahp_demo;

DROP TABLE IF EXISTS banding_alternatif;
DROP TABLE IF EXISTS banding_kriteria;
DROP TABLE IF EXISTS alternatif;
DROP TABLE IF EXISTS kriteria;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE kriteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE alternatif (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE banding_kriteria (
  id INT AUTO_INCREMENT PRIMARY KEY,
  baris_id INT NOT NULL,
  kolom_id INT NOT NULL,
  nilai DECIMAL(12,6) NOT NULL,
  UNIQUE KEY uq_bk (baris_id, kolom_id)
);

CREATE TABLE banding_alternatif (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kriteria_id INT NOT NULL,
  baris_id INT NOT NULL,
  kolom_id INT NOT NULL,
  nilai DECIMAL(12,6) NOT NULL,
  UNIQUE KEY uq_ba (kriteria_id, baris_id, kolom_id)
);

-- Login: admin / admin
INSERT INTO users (username, password, nama) VALUES
('admin', '$2y$10$cHk6vOB1R/Xp2K/Y3E2NEujFZcjJLxJyTub9MXz4PPtaUMxQ3vkLS', 'Administrator');

INSERT INTO kriteria (id, kode, nama) VALUES
(1, 'C1', 'Harga'),
(2, 'C2', 'Kamera'),
(3, 'C3', 'Baterai');

INSERT INTO alternatif (id, kode, nama) VALUES
(1, 'A1', 'Ponsel Alpha'),
(2, 'A2', 'Ponsel Beta'),
(3, 'A3', 'Ponsel Gamma');

-- Perbandingan antar kriteria (Harga paling penting)
INSERT INTO banding_kriteria (baris_id, kolom_id, nilai) VALUES
(1, 2, 3.000000),
(1, 3, 5.000000),
(2, 3, 2.000000);

-- Perbandingan alternatif untuk tiap kriteria
-- C1 Harga (Alpha termurah = terbaik)
INSERT INTO banding_alternatif (kriteria_id, baris_id, kolom_id, nilai) VALUES
(1, 1, 2, 3.000000),
(1, 1, 3, 2.000000),
(1, 2, 3, 0.500000),
-- C2 Kamera (Beta terbaik)
(2, 1, 2, 0.250000),
(2, 1, 3, 0.500000),
(2, 2, 3, 3.000000),
-- C3 Baterai (Gamma terbaik)
(3, 1, 2, 2.000000),
(3, 1, 3, 0.250000),
(3, 2, 3, 0.125000);

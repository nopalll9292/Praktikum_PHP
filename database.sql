CREATE DATABASE db_praktikum;
USE db_praktikum;

CREATE TABLE matakuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    semester INT NOT NULL,
    jenis ENUM('Wajib', 'Pilihan') NOT NULL,
    dosen_pengampu VARCHAR(50) NOT NULL
);

INSERT INTO matakuliah
(kode_mk, nama_mk, sks, semester, jenis, dosen_pengampu)
VALUES
('IF101', 'Algoritma dan Pemrograman', 3, 1, 'Wajib', 'Budi Santoso'),
('IF102', 'Pengantar Teknologi Informasi', 2, 1, 'Wajib', 'Siti Rahmawati'),
('IF201', 'Struktur Data', 3, 3, 'Wajib', 'Andi Pratama'),
('IF202', 'Interaksi Manusia dan Komputer', 2, 3, 'Pilihan', 'Dewi Lestari'),
('IF301', 'Basis Data', 3, 5, 'Wajib', 'Rina Kusuma'),
('IF302', 'Pemrograman Web', 3, 5, 'Wajib', 'Agus Setiawan'),
('IF303', 'Rekayasa Perangkat Lunak', 2, 5, 'Pilihan', 'Maya Putri'),
('IF304', 'Jaringan Komputer', 3, 5, 'Wajib', 'Dedi Kurniawan');
SELECT * FROM matakuliah;
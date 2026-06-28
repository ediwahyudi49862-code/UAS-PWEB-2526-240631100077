-- =============================================
-- DATABASE: Sistem Pendataan Buku
-- UAS Pemrograman Web
-- =============================================

CREATE DATABASE IF NOT EXISTS db_buku;
USE db_buku;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    pengarang VARCHAR(150) NOT NULL,
    penerbit VARCHAR(150) NOT NULL,
    tahun_terbit YEAR NOT NULL,
    genre VARCHAR(100) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal (minimal 5 record)
INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, genre, stok) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Novel', 10),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 'Sejarah', 7),
('Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 'Self-Help', 15),
('Atomic Habits', 'James Clear', 'Gramedia', 2019, 'Self-Help', 12),
('Harry Potter dan Batu Bertuah', 'J.K. Rowling', 'Gramedia', 2000, 'Fantasi', 8),
('Dilan 1990', 'Pidi Baiq', 'Pastel Books', 2014, 'Novel', 5),
('Sapiens', 'Yuval Noah Harari', 'KPG', 2017, 'Sains', 6);

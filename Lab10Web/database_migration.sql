-- Jalankan sekali pada phpMyAdmin setelah memilih database latihan_oop.
-- Menambahkan kolom autentikasi pada tabel users Praktikum 10.
ALTER TABLE users ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN IF NOT EXISTS role VARCHAR(30) NOT NULL DEFAULT 'user';

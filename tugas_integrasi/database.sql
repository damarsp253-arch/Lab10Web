CREATE DATABASE IF NOT EXISTS lab10_modular
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10_modular;

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NULL,
    judul VARCHAR(180) NOT NULL,
    isi TEXT NOT NULL,
    status ENUM('draft','publikasi') NOT NULL DEFAULT 'draft',
    tag VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id)
      REFERENCES kategori(id) ON DELETE SET NULL
);

INSERT IGNORE INTO kategori (id, nama) VALUES
(1, 'Teknologi'), (2, 'Pendidikan'), (3, 'Informasi');

-- Praktikum 11: tabel pengguna untuk autentikasi
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

-- Menjadikan satu akun sebagai admin (setelah akun diregistrasi lewat form):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';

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


-- Praktikum 12: tabel user untuk login (akun awal: admin / admin123)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO users (username, password_hash) VALUES
('admin', '$2y$10$z212zJVkDbUQW37DE2md6uOiYiSsG7wllmqDDpWFliWpwXe1EIQ9e');

USE lab10_modular;

-- Praktikum 12: tabel user untuk login (akun awal: admin / admin123)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO users (username, password_hash) VALUES
('admin', '$2y$10$z212zJVkDbUQW37DE2md6uOiYiSsG7wllmqDDpWFliWpwXe1EIQ9e');

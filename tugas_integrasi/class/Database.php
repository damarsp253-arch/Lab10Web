<?php
/**
 * Class Database menjadi satu pintu akses MySQL.
 * Query dengan data dari pengguna menggunakan prepared statement.
 */
class Database
{
    private $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($config['host'], $config['username'], $config['password'], $config['db_name']);
        $this->conn->set_charset('utf8mb4');
    }

    public function all($sql, $types = '', $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function one($sql, $types = '', $params = [])
    {
        $rows = $this->all($sql, $types, $params);
        return $rows[0] ?? null;
    }

    public function execute($sql, $types = '', $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }

    public function lastInsertId()
    {
        return $this->conn->insert_id;
    }

    /* ===== Praktikum 11: autentikasi ===== */

    public function findUserByEmail($email)
    {
        return $this->one(
            'SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1',
            's',
            [$email]
        );
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = 'user'; // role dikunci di server; registrasi publik tidak bisa memilih role
        return $this->execute(
            'INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)',
            'ssss',
            [$nama, $email, $passwordHash, $role]
        );
    }

    public function getAllUsers()
    {
        return $this->all('SELECT id, nama, email, role FROM users ORDER BY id ASC');
    }
}

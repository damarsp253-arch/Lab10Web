<?php
require_once __DIR__ . '/class/Database.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Nama wajib diisi dan email harus valid.';
    } else {
        try {
            $db = new Database();
            $db->insertUser($nama, $email);
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Data gagal disimpan. Pastikan email belum digunakan.';
        }
    }
}
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Tambah User</title></head>
<body style="font-family:Arial;max-width:650px;margin:40px auto">
<h1>Tambah User</h1><p><?= e($pesan) ?></p>
<form method="post">
<p><label>Nama<br><input name="nama" required></label></p>
<p><label>Email<br><input type="email" name="email" required></label></p>
<button type="submit">Simpan</button>
</form><p><a href="index.php">Kembali</a></p>
</body></html>

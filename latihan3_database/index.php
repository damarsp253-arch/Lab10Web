<?php
require_once __DIR__ . '/class/Database.php';
$pesan = '';
$users = [];

try {
    $db = new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = 'Koneksi atau pembacaan database gagal. Periksa MySQL dan config.php.';
}
function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Latihan 3 - Database</title>
<style>body{font-family:Arial;background:#f3f6fb;padding:28px;color:#172033}main{max-width:850px;margin:auto;background:white;padding:24px;border-radius:10px}table{width:100%;border-collapse:collapse}th,td{padding:10px;border:1px solid #d8e0eb;text-align:left}th{background:#e8eff9}.msg{background:#e8f2ff;padding:12px}</style>
</head><body><main>
<h1>Latihan 3 — Class Database</h1>
<p class="msg"><?= e($pesan ?: 'Koneksi database berhasil. Data users di bawah dibaca melalui class Database.') ?></p>
<p><a href="tambah.php">Tambah user</a></p>
<table><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$users): ?><tr><td colspan="4">Belum ada data user.</td></tr><?php endif; ?>
<?php foreach ($users as $user): ?>
<tr><td><?= e($user['id']) ?></td><td><?= e($user['nama']) ?></td><td><?= e($user['email']) ?></td>
<td><form method="post" action="hapus.php" onsubmit="return confirm('Hapus user ini?')"><input type="hidden" name="id" value="<?= e($user['id']) ?>"><button type="submit">Hapus</button></form></td></tr>
<?php endforeach; ?>
</tbody></table>
</main></body></html>

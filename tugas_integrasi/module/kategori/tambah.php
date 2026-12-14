<?php
$db = new Database();
$error = '';
$nama = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    if ($nama === '') $error = 'Nama kategori wajib diisi.';
    else {
        try {
            $db->execute('INSERT INTO kategori (nama) VALUES (?)', 's', [$nama]);
            header('Location: /lab10_php_oop/tugas_integrasi/kategori/index'); exit;
        } catch (Throwable $e) { $error = 'Kategori gagal disimpan. Nama mungkin sudah digunakan.'; }
    }
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<h2>Tambah Kategori</h2>
<?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= Auth::token() ?>"><div class="form-group"><label for="nama">Nama Kategori</label><input id="nama" name="nama" value="<?= e($nama) ?>" required></div><button class="button">Simpan</button></form>

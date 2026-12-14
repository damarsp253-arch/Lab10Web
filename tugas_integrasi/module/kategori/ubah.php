<?php
$db = new Database();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$category = $id ? $db->one('SELECT * FROM kategori WHERE id=?', 'i', [$id]) : null;
if (!$category) { http_response_code(404); echo '<h2>Kategori tidak ditemukan.</h2>'; return; }
$error = '';
$nama = $category['nama'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    if ($nama === '') $error = 'Nama kategori wajib diisi.';
    else {
        try {
            $db->execute('UPDATE kategori SET nama=? WHERE id=?', 'si', [$nama,$id]);
            header('Location: /lab10_php_oop/tugas_integrasi/kategori/index'); exit;
        } catch (Throwable $e) { $error = 'Kategori gagal diperbarui. Nama mungkin sudah digunakan.'; }
    }
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<h2>Ubah Kategori</h2>
<?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= Auth::token() ?>"><div class="form-group"><label for="nama">Nama Kategori</label><input id="nama" name="nama" value="<?= e($nama) ?>" required></div><button class="button">Simpan Perubahan</button></form>

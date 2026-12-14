<?php
$db = new Database();
$categories = $db->all('SELECT k.id, k.nama, COUNT(a.id) AS jumlah_artikel FROM kategori k LEFT JOIN artikel a ON a.kategori_id=k.id GROUP BY k.id, k.nama ORDER BY k.nama');
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<h2>Daftar Kategori</h2>
<a class="button" href="/lab10_php_oop/tugas_integrasi/kategori/tambah">+ Tambah Kategori</a>
<table class="table"><thead><tr><th>Nama Kategori</th><th>Jumlah Artikel</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$categories): ?><tr><td colspan="3">Belum ada kategori.</td></tr><?php endif; ?>
<?php foreach ($categories as $category): ?><tr><td><?= e($category['nama']) ?></td><td><?= (int)$category['jumlah_artikel'] ?></td><td><a class="button secondary" href="/lab10_php_oop/tugas_integrasi/kategori/ubah?id=<?= (int)$category['id'] ?>">Ubah</a></td></tr><?php endforeach; ?>
</tbody></table>

<?php
$db = new Database();
$articles = $db->all('SELECT a.id, a.judul, a.status, a.tag, k.nama AS kategori FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id ORDER BY a.id DESC');
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
?>
<h2>Daftar Artikel</h2>
<p>Kelola data artikel melalui operasi CRUD.</p>
<a class="button" href="/lab10_php_oop/tugas_integrasi/artikel/tambah">+ Tambah Artikel</a>
<table class="table"><thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$articles): ?><tr><td colspan="5">Belum ada artikel.</td></tr><?php endif; ?>
<?php foreach ($articles as $article): ?>
<tr><td><?= e($article['judul']) ?></td><td><?= e($article['kategori'] ?? 'Tanpa kategori') ?></td><td><?= e($article['status']) ?></td><td><?= e($article['tag']) ?></td>
<td><div class="actions"><a class="button secondary" href="/lab10_php_oop/tugas_integrasi/artikel/ubah?id=<?= (int)$article['id'] ?>">Ubah</a>
<form method="post" action="/lab10_php_oop/tugas_integrasi/artikel/hapus" onsubmit="return confirm('Hapus artikel ini?')"><input type="hidden" name="csrf" value="<?= Auth::token() ?>"><input type="hidden" name="id" value="<?= (int)$article['id'] ?>"><button class="danger" type="submit">Hapus</button></form></div></td></tr>
<?php endforeach; ?>
</tbody></table>

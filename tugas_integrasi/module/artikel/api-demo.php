<?php
$db = new Database();
$categories = $db->all('SELECT id, nama FROM kategori ORDER BY nama');
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<h2>Demo REST API Artikel</h2>
<?php if (!Auth::check()): ?><div class="notice">Anda belum login. Data bisa dibaca, tetapi perubahan akan ditolak (401).</div><?php endif; ?>
<div id="pesan" role="status" aria-live="polite"></div>

<h3 id="judul-form">Tambah Artikel</h3>
<!-- novalidate: agar penolakan input kosong oleh server (400) bisa diuji -->
<form id="form-artikel" novalidate>
    <input type="hidden" name="id">
    <div class="form-group"><label for="judul">Judul</label><input id="judul" name="judul"></div>
    <div class="form-group"><label for="kategori_id">Kategori</label><select id="kategori_id" name="kategori_id">
        <option value="">-- Pilih kategori --</option>
        <?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>"><?= e($category['nama']) ?></option><?php endforeach; ?>
    </select></div>
    <div class="form-group"><label for="status">Status</label><select id="status" name="status"><option value="draft">Draft</option><option value="publikasi">Publikasi</option></select></div>
    <div class="form-group"><label for="tag">Tag</label><input id="tag" name="tag"></div>
    <div class="form-group"><label for="isi">Isi Artikel</label><textarea id="isi" name="isi"></textarea></div>
    <button class="button" type="submit">Simpan</button>
    <button class="button secondary" type="button" id="batal" hidden>Batal</button>
</form>

<h3>Daftar Artikel dari API</h3>
<div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
<script src="/lab10_php_oop/tugas_integrasi/assets/js/artikel-api.js" defer></script>

<?php
// Pengayaan B: validasi server-side dan mempertahankan nilai input saat ada kesalahan.
$values = ['judul'=>'', 'kategori'=>'', 'status'=>'draft', 'tag'=>'', 'isi'=>''];
$errors = [];
$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $default) $values[$key] = trim((string)($_POST[$key] ?? $default));
    if ($values['judul'] === '') $errors[] = 'Judul wajib diisi.';
    if ($values['kategori'] === '') $errors[] = 'Kategori wajib dipilih.';
    if ($values['isi'] === '') $errors[] = 'Isi artikel wajib diisi.';
    if (!in_array($values['status'], ['draft','publikasi'], true)) $errors[] = 'Status tidak valid.';
    $submitted = !$errors;
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pengayaan Form Artikel</title>
<style>body{font-family:Arial;background:#f3f6fb;padding:25px}main{max-width:700px;margin:auto;background:white;padding:25px;border-radius:10px}.field{margin:15px 0}.field label{display:block;font-weight:bold;margin-bottom:6px}input,select,textarea{width:100%;padding:10px;border:1px solid #bbc7d7;border-radius:6px;box-sizing:border-box}textarea{min-height:130px}.error{color:#a11;background:#fff0f0;padding:10px}</style></head><body><main>
<h1>Pengayaan B — Form Artikel</h1>
<?php if ($errors): ?><div class="error"><b>Periksa kembali:</b><ul><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?php if ($submitted): ?><p style="color:green">Validasi berhasil. Data siap diproses lebih lanjut.</p><?php endif; ?>
<form method="post">
<div class="field"><label>Judul</label><input name="judul" value="<?= e($values['judul']) ?>" required></div>
<div class="field"><label>Kategori</label><select name="kategori" required><option value="">-- Pilih --</option><?php foreach(['Teknologi','Pendidikan','Informasi'] as $cat): ?><option value="<?= e($cat) ?>" <?= $values['kategori']===$cat?'selected':'' ?>><?= e($cat) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Status</label><select name="status"><option value="draft" <?= $values['status']==='draft'?'selected':'' ?>>Draft</option><option value="publikasi" <?= $values['status']==='publikasi'?'selected':'' ?>>Publikasi</option></select></div>
<div class="field"><label>Tag</label><input name="tag" value="<?= e($values['tag']) ?>" placeholder="PHP, OOP, Web"></div>
<div class="field"><label>Isi</label><textarea name="isi" required><?= e($values['isi']) ?></textarea></div>
<button type="submit">Validasi Artikel</button>
</form></main></body></html>

<?php
$db = new Database();
$categories = $db->all('SELECT id, nama FROM kategori ORDER BY nama');
$errors = [];
$values = ['judul' => '', 'isi' => '', 'kategori_id' => '', 'status' => 'draft', 'tag' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) $values[$key] = trim((string)($_POST[$key] ?? $value));
    if ($values['judul'] === '') $errors[] = 'Judul wajib diisi.';
    if ($values['isi'] === '') $errors[] = 'Isi artikel wajib diisi.';
    if (!in_array($values['status'], ['draft', 'publikasi'], true)) $errors[] = 'Status tidak valid.';
    if (!$errors) {
        $kategoriId = $values['kategori_id'] === '' ? null : (int)$values['kategori_id'];
        $db->execute('INSERT INTO artikel (kategori_id, judul, isi, status, tag) VALUES (?, ?, ?, ?, ?)', 'issss', [$kategoriId, $values['judul'], $values['isi'], $values['status'], $values['tag']]);
        header('Location: /lab10_php_oop/tugas_integrasi/artikel/index');
        exit;
    }
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$pageTitle = 'Tambah Artikel';
?>
<h2>Tambah Artikel</h2>
<?php foreach ($errors as $error): ?><div class="notice error"><?= e($error) ?></div><?php endforeach; ?>
<?php
$form = new Form();
$form->addField('judul', 'Judul', 'text', $values['judul'], [], true);
$options = ['' => '-- Pilih kategori --'];
foreach ($categories as $category) $options[$category['id']] = $category['nama'];
$form->addField('kategori_id', 'Kategori', 'select', $values['kategori_id'], $options);
$form->addField('status', 'Status (draft/publikasi)', 'select', $values['status'], ['draft'=>'Draft','publikasi'=>'Publikasi'], true);
$form->addField('tag', 'Tag (pisahkan dengan koma)', 'text', $values['tag']);
$form->addField('isi', 'Isi Artikel', 'textarea', $values['isi'], [], true);
$form->display();
?>

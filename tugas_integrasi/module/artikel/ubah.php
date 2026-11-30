<?php
$db = new Database();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$article = $id ? $db->one('SELECT * FROM artikel WHERE id = ?', 'i', [$id]) : null;
if (!$article) { http_response_code(404); echo '<h2>Artikel tidak ditemukan.</h2>'; return; }
$categories = $db->all('SELECT id, nama FROM kategori ORDER BY nama');
$errors = [];
$values = ['judul'=>$article['judul'], 'kategori_id'=>$article['kategori_id'] ?? '', 'status'=>$article['status'], 'tag'=>$article['tag'], 'isi'=>$article['isi']];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) $values[$key] = trim((string)($_POST[$key] ?? $value));
    if ($values['judul'] === '') $errors[] = 'Judul wajib diisi.';
    if ($values['isi'] === '') $errors[] = 'Isi artikel wajib diisi.';
    if (!in_array($values['status'], ['draft','publikasi'], true)) $errors[] = 'Status tidak valid.';
    if (!$errors) {
        $kategoriId = $values['kategori_id'] === '' ? null : (int)$values['kategori_id'];
        $db->execute('UPDATE artikel SET kategori_id=?, judul=?, isi=?, status=?, tag=? WHERE id=?', 'issssi', [$kategoriId,$values['judul'],$values['isi'],$values['status'],$values['tag'],$id]);
        header('Location: /lab10_php_oop/tugas_integrasi/artikel/index'); exit;
    }
}
$categoriesOptions = ['' => '-- Pilih kategori --'];
foreach ($categories as $category) $categoriesOptions[$category['id']] = $category['nama'];
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<h2>Ubah Artikel</h2>
<?php foreach ($errors as $error): ?><div class="notice error"><?= e($error) ?></div><?php endforeach; ?>
<?php
$form = new Form();
$form->addField('judul','Judul','text',$values['judul'],[],true);
$form->addField('kategori_id','Kategori','select',$values['kategori_id'],$categoriesOptions);
$form->addField('status','Status','select',$values['status'],['draft'=>'Draft','publikasi'=>'Publikasi'],true);
$form->addField('tag','Tag','text',$values['tag']);
$form->addField('isi','Isi Artikel','textarea',$values['isi'],[],true);
$form->display();
?>

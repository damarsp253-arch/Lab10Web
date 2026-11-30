<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form('proses.php', 'Kirim Data Mahasiswa');
$form->addField('nama', 'Nama Lengkap', 'text', [], true);
$form->addField('email', 'Email', 'text', [], true);
$form->addField('tanggal_lahir', 'Tanggal Lahir', 'date', [], true);
$form->addField('password', 'Password', 'password', [], true);
$form->addField('jenis_kelamin', 'Jenis Kelamin', 'radio', [
    'L' => 'Laki-laki',
    'P' => 'Perempuan'
], true);
$form->addField('agama', 'Agama', 'select', [
    '' => '-- Pilih agama --',
    'Islam' => 'Islam',
    'Kristen' => 'Kristen',
    'Katolik' => 'Katolik',
    'Hindu' => 'Hindu',
    'Buddha' => 'Buddha'
], true, '');
$form->addField('hobi', 'Hobi (boleh lebih dari satu)', 'checkbox', [
    'Membaca' => 'Membaca',
    'Coding' => 'Coding',
    'Olahraga' => 'Olahraga',
    'Musik' => 'Musik'
]);
$form->addField('alamat', 'Alamat Lengkap', 'textarea', [], true, 'Cikarang');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Latihan 2 - Form Dinamis</title>
<style>
body{font-family:Arial,sans-serif;background:#f3f6fb;color:#172033;padding:28px}
main{max-width:720px;margin:auto;background:#fff;padding:26px;border-radius:12px}
.field{margin:16px 0}.field>label{display:block;font-weight:bold;margin-bottom:7px}
input:not([type=radio]):not([type=checkbox]),select,textarea{box-sizing:border-box;width:100%;padding:10px;border:1px solid #bdc8d8;border-radius:6px}
.choice{display:inline-block;margin:5px 12px 5px 0}button{padding:11px 18px;background:#1d4ed8;color:white;border:0;border-radius:6px;cursor:pointer}
</style>
</head>
<body><main>
<h1>Latihan 2 — Pengembangan Form</h1>
<p>Form ini menguji input text, date, password, radio, select, checkbox, dan textarea.</p>
<?php $form->displayForm(); ?>
</main></body></html>

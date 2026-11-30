<?php
// Halaman penerima POST. Semua nilai yang ditampilkan kembali di-escape.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$tanggal = trim($_POST['tanggal_lahir'] ?? '');
$jenisKelamin = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$hobi = $_POST['hobi'] ?? [];
$alamat = trim($_POST['alamat'] ?? '');

$errors = [];
if ($nama === '') $errors[] = 'Nama wajib diisi.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
if ($tanggal === '') $errors[] = 'Tanggal lahir wajib diisi.';
if (!in_array($jenisKelamin, ['L', 'P'], true)) $errors[] = 'Jenis kelamin wajib dipilih.';
if ($agama === '') $errors[] = 'Agama wajib dipilih.';
if (!is_array($hobi)) $hobi = [];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hasil Form</title>
<style>body{font-family:Arial;background:#f3f6fb;padding:28px;color:#172033}main{max-width:700px;margin:auto;background:white;padding:24px;border-radius:10px}.error{color:#b91c1c}dt{font-weight:bold;margin-top:12px}dd{margin:4px 0}</style>
</head><body><main>
<h1>Hasil Pengiriman Form</h1>
<?php if ($errors): ?>
    <h2 class="error">Data belum valid</h2>
    <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
    <p><a href="index.php">Kembali ke form</a></p>
<?php else: ?>
    <p>Data berhasil diterima oleh halaman proses.php.</p>
    <dl>
        <dt>Nama</dt><dd><?= e($nama) ?></dd>
        <dt>Email</dt><dd><?= e($email) ?></dd>
        <dt>Tanggal lahir</dt><dd><?= e($tanggal) ?></dd>
        <dt>Jenis kelamin</dt><dd><?= e($jenisKelamin === 'L' ? 'Laki-laki' : 'Perempuan') ?></dd>
        <dt>Agama</dt><dd><?= e($agama) ?></dd>
        <dt>Hobi</dt><dd><?= e(implode(', ', array_map('strval', $hobi))) ?></dd>
        <dt>Alamat</dt><dd><?= nl2br(e($alamat)) ?></dd>
    </dl>
    <p>Password diterima melalui POST tetapi sengaja tidak ditampilkan kembali.</p>
<?php endif; ?>
<a href="index.php">Kembali</a>
</main></body></html>

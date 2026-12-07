<?php
$pesan = '';
$berhasil = false;
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    // Field "role" dari POST sengaja diabaikan: role selalu 'user' (lihat Database::registerUser).

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Nama dan email yang valid wajib diisi.';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sama.';
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = 'Email sudah terdaftar.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $berhasil = $db->registerUser($nama, $email, $hash);
                $pesan = $berhasil ? 'Registrasi berhasil. Silakan login.' : 'Registrasi gagal.';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Terjadi kesalahan pada proses registrasi.';
        }
    }
}
$pageTitle = 'Registrasi';
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ''): ?>
<div class="notice <?= $berhasil ? 'success' : 'error' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php
$form = new Form('', 'Daftar');
$form->addField('nama', 'Nama', 'text', $berhasil ? '' : $nama, [], true);
$form->addField('email', 'Email', 'email', $berhasil ? '' : $email, [], true);
$form->addField('password', 'Password (minimal 8 karakter)', 'password', '', [], true);
$form->addField('konfirmasi', 'Konfirmasi Password', 'password', '', [], true);
$form->display();
?>
<p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>

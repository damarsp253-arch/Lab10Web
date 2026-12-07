<?php
if (Auth::check()) {
    header('Location: ' . BASE_URL . '/dashboard/index');
    exit;
}

$pesan = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            // Jangan menyimpan password / password_hash ke session.
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit;
        }
        // Pesan umum agar tidak membocorkan apakah email terdaftar.
        $pesan = 'Email atau password tidak sesuai.';
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = 'Terjadi kesalahan saat login.';
    }
}
$pageTitle = 'Login';
?>
<h2>Login</h2>
<?php if ($pesan !== ''): ?>
<div class="notice error"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php
$form = new Form('', 'Login');
$form->addField('email', 'Email', 'email', $email, [], true);
$form->addField('password', 'Password', 'password', '', [], true);
$form->display();
?>
<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>

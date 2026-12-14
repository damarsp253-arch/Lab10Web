<?php
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    if (Auth::attempt(new Database(), $username, (string)($_POST['password'] ?? ''))) {
        header('Location: /lab10_php_oop/tugas_integrasi/artikel/index');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<h2>Login</h2>
<?php if ($error): ?><div class="notice error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php
$form = new Form('', 'Login');
$form->addField('username', 'Username', 'text', $username, [], true);
$form->addField('password', 'Password', 'password', '', [], true);
$form->display();
?>

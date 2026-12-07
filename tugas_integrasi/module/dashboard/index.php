<?php
$user = Auth::user();
$pageTitle = 'Dashboard';
?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?>.</p>
<p>Email: <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Role: <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></p>
<div class="actions">
    <a class="button" href="<?= BASE_URL ?>/profil/index">Lihat Profil</a>
    <a class="button secondary" href="<?= BASE_URL ?>/auth/logout">Logout</a>
</div>

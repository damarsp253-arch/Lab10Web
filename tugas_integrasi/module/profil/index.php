<?php
$user = Auth::user();
$pageTitle = 'Profil';
?>
<h2>Profil Saya</h2>
<table class="table">
    <tr><th>Nama</th><td><?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Email</th><td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    <tr><th>Role</th><td><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></td></tr>
</table>
<p><a class="button secondary" href="<?= BASE_URL ?>/dashboard/index">Kembali ke Dashboard</a></p>

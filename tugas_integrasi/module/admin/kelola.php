<?php
// Router sudah membatasi route ini untuk admin; dicek lagi di sini sebagai lapisan kedua.
Auth::requireRole('admin');

$db = new Database();
$users = $db->getAllUsers();
$pageTitle = 'Kelola Pengguna';
?>
<h2>Kelola Pengguna (Admin)</h2>
<p>Halaman ini hanya dapat diakses oleh role admin.</p>
<table class="table">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int) $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

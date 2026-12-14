<aside class="sidebar">
<h3>Navigasi</h3>
<a href="/lab10_php_oop/tugas_integrasi/artikel/index">Daftar Artikel</a>
<a href="/lab10_php_oop/tugas_integrasi/artikel/tambah">Tambah Artikel</a>
<a href="/lab10_php_oop/tugas_integrasi/kategori/index">Daftar Kategori</a>
<a href="/lab10_php_oop/tugas_integrasi/kategori/tambah">Tambah Kategori</a>
<a href="/lab10_php_oop/tugas_integrasi/artikel/api-demo">Demo API</a>
<?php if (Auth::check()): ?>
<form method="post" action="/lab10_php_oop/tugas_integrasi/auth/logout"><input type="hidden" name="csrf" value="<?= Auth::token() ?>"><button class="danger" type="submit">Logout (<?= htmlspecialchars($_SESSION['user']['username'], ENT_QUOTES, 'UTF-8') ?>)</button></form>
<?php else: ?>
<a href="/lab10_php_oop/tugas_integrasi/auth/login">Login</a>
<?php endif; ?>
</aside>

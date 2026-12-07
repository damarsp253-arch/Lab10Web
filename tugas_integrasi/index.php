<?php
// session_start() harus paling awal, sebelum ada output apa pun.
session_start();
// Buffer output agar header()/session_regenerate_id() di modul tetap aman
// walaupun template header.php sudah menghasilkan HTML.
ob_start();

// Base URL otomatis, contoh: /lab10_php_oop/tugas_integrasi
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

// PATH_INFO berasal dari rewrite .htaccess. Nilai route hanya dipilih dari whitelist.
$path = $_SERVER['PATH_INFO'] ?? '/artikel/index';
$segments = array_values(array_filter(explode('/', trim($path, '/'))));
$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';

$routes = [
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus' => __DIR__ . '/module/artikel/hapus.php',
    'kategori/index' => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah' => __DIR__ . '/module/kategori/ubah.php',
    'auth/register' => __DIR__ . '/module/auth/register.php',
    'auth/login' => __DIR__ . '/module/auth/login.php',
    'auth/logout' => __DIR__ . '/module/auth/logout.php',
    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',
    'profil/index' => __DIR__ . '/module/profil/index.php',
    'admin/kelola' => __DIR__ . '/module/admin/kelola.php',
];

// Route yang wajib login (diperiksa di server, bukan hanya menyembunyikan menu).
$protectedRoutes = [
    'dashboard/index',
    'profil/index',
    'artikel/tambah',
    'artikel/ubah',
    'artikel/hapus',
    'kategori/tambah',
    'kategori/ubah',
];

// Route khusus role admin.
$adminRoutes = [
    'admin/kelola',
];

$routeKey = $module . '/' . $page;

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole('admin');
}

$pageTitle = 'Aplikasi Modular';
include __DIR__ . '/template/header.php';

if (isset($routes[$routeKey]) && file_exists($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<h2>404 — Halaman tidak ditemukan</h2><p>Route tidak terdaftar pada whitelist.</p>';
}

include __DIR__ . '/template/footer.php';

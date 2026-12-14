<?php
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';
session_start();
ob_start(); // agar header redirect tetap bisa dikirim dari module

// PATH_INFO berasal dari rewrite .htaccess. Nilai route hanya dipilih dari whitelist.
$path = $_SERVER['PATH_INFO'] ?? '/artikel/index';
$segments = array_values(array_filter(explode('/', trim($path, '/'))));
$module = $segments[0] ?? 'artikel';
$page = $segments[1] ?? 'index';

$routes = [
    'auth/login' => __DIR__ . '/module/auth/login.php',
    'auth/logout' => __DIR__ . '/module/auth/logout.php',
    'artikel/api-demo' => __DIR__ . '/module/artikel/api-demo.php',
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus' => __DIR__ . '/module/artikel/hapus.php',
    'kategori/index' => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah' => __DIR__ . '/module/kategori/ubah.php',
];

$routeKey = $module . '/' . $page;
$pageTitle = 'Aplikasi Modular';

// Halaman yang mengubah data hanya untuk user yang sudah login.
$protected = ['artikel/tambah', 'artikel/ubah', 'artikel/hapus', 'kategori/tambah', 'kategori/ubah'];
if (in_array($routeKey, $protected, true) && !Auth::check()) {
    header('Location: /lab10_php_oop/tugas_integrasi/auth/login');
    exit;
}
// Semua form POST wajib membawa token CSRF.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Auth::validToken($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('403 - Token CSRF tidak valid. Muat ulang halaman lalu coba lagi.');
}
include __DIR__ . '/template/header.php';

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<h2>404 — Halaman tidak ditemukan</h2><p>Route tidak terdaftar pada whitelist.</p>';
}

include __DIR__ . '/template/footer.php';

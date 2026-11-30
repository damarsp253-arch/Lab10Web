<?php
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
session_start();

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
];

$routeKey = $module . '/' . $page;
$pageTitle = 'Aplikasi Modular';
include __DIR__ . '/template/header.php';

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<h2>404 — Halaman tidak ditemukan</h2><p>Route tidak terdaftar pada whitelist.</p>';
}

include __DIR__ . '/template/footer.php';

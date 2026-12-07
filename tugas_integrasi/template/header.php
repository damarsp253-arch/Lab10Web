<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Aplikasi Modular', ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<header class="topbar"><div class="wrap"><h1>Aplikasi CRUD Modular</h1><span>Praktikum 11 — Autentikasi dan Session<?php if (Auth::check()): ?> | <?= htmlspecialchars(Auth::user()['nama'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars(Auth::user()['role'], ENT_QUOTES, 'UTF-8') ?>)<?php endif; ?></span></div></header>
<div class="layout wrap">
<?php include __DIR__ . '/sidebar.php'; ?>
<main class="content">

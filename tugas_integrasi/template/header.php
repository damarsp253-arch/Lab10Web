<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="<?= Auth::token() ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Aplikasi Modular', ENT_QUOTES, 'UTF-8') ?></title>
<link rel="stylesheet" href="/lab10_php_oop/tugas_integrasi/assets/style.css">
</head>
<body>
<header class="topbar"><div class="wrap"><h1>Aplikasi CRUD Modular</h1><span>Praktikum 10 — PHP OOP</span></div></header>
<div class="layout wrap">
<?php include __DIR__ . '/sidebar.php'; ?>
<main class="content">

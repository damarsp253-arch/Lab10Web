<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') Auth::logout();
header('Location: /lab10_php_oop/tugas_integrasi/auth/login');
exit;

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $db = new Database();
        $db->execute('DELETE FROM artikel WHERE id = ?', 'i', [$id]);
    }
}
header('Location: /lab10_php_oop/tugas_integrasi/artikel/index');
exit;

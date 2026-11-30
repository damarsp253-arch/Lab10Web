<?php
require_once __DIR__ . '/class/Database.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        try {
            $db = new Database();
            $db->deleteUser($id);
        } catch (Throwable $e) {
            error_log($e->getMessage());
        }
    }
}
header('Location: index.php');
exit;

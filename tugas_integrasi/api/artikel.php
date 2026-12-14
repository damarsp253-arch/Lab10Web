<?php
/** REST API artikel: GET, POST, PUT, PATCH, DELETE. Selalu membalas JSON. */
ini_set('display_errors', '0'); // detail error hanya masuk log, tidak ke client

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

function respond($status, $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail($status, $message)
{
    respond($status, ['success' => false, 'message' => $message]);
}

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    fail(405, 'Method tidak diizinkan');
}

// Semua method selain GET mengubah data: wajib login dan token CSRF.
if ($method !== 'GET') {
    if (!Auth::check()) fail(401, 'Silakan login terlebih dahulu');
    if (!Auth::validToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) fail(403, 'Token CSRF tidak valid');
}

try {
    $db = new Database();
    $select = 'SELECT a.id, a.judul, a.isi, a.status, a.tag, a.kategori_id, k.nama AS kategori
               FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id';

    $id = null;
    if (isset($_GET['id'])) {
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) fail(400, 'ID tidak valid');
    }

    if ($method === 'GET') {
        if ($id === null) {
            respond(200, ['success' => true, 'data' => $db->all($select . ' ORDER BY a.id DESC')]);
        }
        $row = $db->one($select . ' WHERE a.id = ?', 'i', [$id]);
        if (!$row) fail(404, 'Artikel tidak ditemukan');
        respond(200, ['success' => true, 'data' => $row]);
    }

    // PUT, PATCH, DELETE bekerja pada satu artikel: ?id=...
    $current = null;
    if ($method !== 'POST') {
        if ($id === null) fail(400, 'Parameter id wajib diisi');
        $current = $db->one('SELECT * FROM artikel WHERE id = ?', 'i', [$id]);
        if (!$current) fail(404, 'Artikel tidak ditemukan');
    }

    if ($method === 'DELETE') {
        $db->execute('DELETE FROM artikel WHERE id = ?', 'i', [$id]);
        respond(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) fail(400, 'Body harus berupa JSON yang valid');

    // PATCH memakai nilai lama untuk field yang tidak dikirim; POST/PUT mengganti semuanya.
    $defaults = $method === 'PATCH' ? $current : ['judul' => '', 'isi' => '', 'status' => 'draft', 'tag' => '', 'kategori_id' => null];
    $data = [];
    foreach (['judul', 'isi', 'status', 'tag'] as $field) {
        $value = array_key_exists($field, $input) ? $input[$field] : $defaults[$field];
        if ($value !== null && !is_string($value)) fail(400, "Field $field harus berupa teks");
        $data[$field] = trim((string) $value);
    }

    if ($data['judul'] === '' || $data['isi'] === '') fail(400, 'Judul dan isi wajib diisi');
    if (mb_strlen($data['judul']) > 180) fail(400, 'Judul maksimal 180 karakter');
    if (mb_strlen($data['tag']) > 255) fail(400, 'Tag maksimal 255 karakter');
    if (!in_array($data['status'], ['draft', 'publikasi'], true)) fail(400, 'Status harus draft atau publikasi');

    $kategoriId = array_key_exists('kategori_id', $input) ? $input['kategori_id'] : $defaults['kategori_id'];
    if ($kategoriId === '') $kategoriId = null;
    if ($kategoriId !== null) {
        $kategoriId = filter_var($kategoriId, FILTER_VALIDATE_INT);
        if ($kategoriId === false || !$db->one('SELECT id FROM kategori WHERE id = ?', 'i', [$kategoriId])) {
            fail(400, 'Kategori tidak ditemukan');
        }
    }

    $values = [$kategoriId, $data['judul'], $data['isi'], $data['status'], $data['tag']];
    if ($method === 'POST') {
        $db->execute('INSERT INTO artikel (kategori_id, judul, isi, status, tag) VALUES (?, ?, ?, ?, ?)', 'issss', $values);
        respond(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan', 'id' => $db->lastInsertId()]);
    }

    $values[] = $id;
    $db->execute('UPDATE artikel SET kategori_id=?, judul=?, isi=?, status=?, tag=? WHERE id=?', 'issssi', $values);
    respond(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    fail(500, 'Terjadi kesalahan pada server');
}

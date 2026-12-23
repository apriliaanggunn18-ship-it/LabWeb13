<?php
// Endpoint REST API: hanya mengirim JSON, tidak memuat template HTML.
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function apiResponse($status, $payload) {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
function readJsonInput() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) apiResponse(400, ['success'=>false, 'message'=>'Body JSON tidak valid.']);
    return $data;
}
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$allowed = ['GET','POST','PUT','PATCH','DELETE'];
if (!in_array($method, $allowed, true)) apiResponse(405, ['success'=>false,'message'=>'Method tidak diizinkan.']);

// Semua operasi yang mengubah data wajib login.
if (in_array($method, ['POST','PUT','PATCH','DELETE'], true) && empty($_SESSION['user'])) {
    apiResponse(401, ['success'=>false,'message'=>'Silakan login terlebih dahulu.']);
}
if (in_array($method, ['POST','PUT','PATCH','DELETE'], true)) {
    $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        apiResponse(403, ['success'=>false,'message'=>'Token CSRF tidak valid. Muat ulang halaman dan coba lagi.']);
    }
}
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
if (isset($_GET['id']) && (!$id || $id < 1)) apiResponse(400, ['success'=>false,'message'=>'ID tidak valid.']);

try {
    $db = new Database();
    if ($method === 'GET') {
        $data = $db->getArtikelApi($id);
        if ($id !== null && !$data) apiResponse(404, ['success'=>false,'message'=>'Artikel tidak ditemukan.']);
        apiResponse(200, ['success'=>true,'data'=>$data]);
    }

    if ($method === 'POST') {
        $input = readJsonInput();
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');
        $kategori = trim($input['kategori'] ?? 'Teknologi');
        $status = trim($input['status'] ?? 'Draft');
        $tag = trim($input['tag'] ?? '');
        if ($judul === '' || $isi === '') apiResponse(400, ['success'=>false,'message'=>'Judul dan isi wajib diisi.']);
        if (mb_strlen($judul) > 150) apiResponse(400, ['success'=>false,'message'=>'Judul maksimal 150 karakter.']);
        $newId = $db->createArtikelApi($judul, $isi, $kategori, $status, $tag);
        apiResponse(201, ['success'=>true,'message'=>'Artikel berhasil ditambahkan.','id'=>$newId]);
    }

    if ($id === null) apiResponse(400, ['success'=>false,'message'=>'ID artikel wajib disertakan.']);
    if ($method === 'PUT' || $method === 'PATCH') {
        $input = readJsonInput();
        $old = $db->getArtikelApi($id);
        if (!$old) apiResponse(404, ['success'=>false,'message'=>'Artikel tidak ditemukan.']);
        $judul = trim($input['judul'] ?? ($method === 'PATCH' ? $old['judul'] : ''));
        $isi = trim($input['isi'] ?? ($method === 'PATCH' ? $old['isi'] : ''));
        $kategori = trim($input['kategori'] ?? ($method === 'PATCH' ? $old['kategori'] : 'Teknologi'));
        $status = trim($input['status'] ?? ($method === 'PATCH' ? $old['status'] : 'Draft'));
        $tag = trim($input['tag'] ?? ($method === 'PATCH' ? $old['tag'] : ''));
        if ($judul === '' || $isi === '') apiResponse(400, ['success'=>false,'message'=>'Judul dan isi wajib diisi.']);
        $db->updateArtikelApi($id, $judul, $isi, $kategori, $status, $tag);
        apiResponse(200, ['success'=>true,'message'=>'Artikel berhasil diperbarui.']);
    }

    if ($method === 'DELETE') {
        if (!$db->getArtikelApi($id)) apiResponse(404, ['success'=>false,'message'=>'Artikel tidak ditemukan.']);
        $db->deleteArtikelApi($id);
        apiResponse(200, ['success'=>true,'message'=>'Artikel berhasil dihapus.']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    apiResponse(500, ['success'=>false,'message'=>'Terjadi kesalahan pada server. Periksa koneksi database.']);
}

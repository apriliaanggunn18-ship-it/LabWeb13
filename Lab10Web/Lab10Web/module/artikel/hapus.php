<?php
require_once __DIR__ . '/../../class/Database.php';
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
if ($id > 0 && $db->deleteArtikel($id)) {
    header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Artikel berhasil dihapus."));
    exit;
}
header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Artikel gagal dihapus."));
exit;

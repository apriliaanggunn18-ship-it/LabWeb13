<?php
require_once __DIR__ . '/../../class/Form.php';
require_once __DIR__ . '/../../class/Database.php';

$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikelById($id);
if (!$artikel) {
    echo "<h2>Data artikel tidak ditemukan.</h2>";
    return;
}
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = trim($_POST["status"] ?? "");
    $tag = trim($_POST["tag"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $kategori === "" || $isi === "") {
        $pesan = "Judul, kategori, dan isi wajib diisi.";
    } elseif ($db->updateArtikel($id, $judul, $kategori, $status, $tag, $isi)) {
        header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Artikel berhasil diubah."));
        exit;
    } else {
        $pesan = "Artikel gagal diubah.";
    }
}
$form = new Form("", "Simpan Perubahan");
$form->addField("judul", "Judul Artikel", "text", [], true, $_POST["judul"] ?? $artikel["judul"]);
$form->addField("kategori", "Kategori", "select", ["Pemrograman"=>"Pemrograman", "Teknologi"=>"Teknologi", "Pendidikan"=>"Pendidikan"], true, $_POST["kategori"] ?? $artikel["kategori"]);
$form->addField("status", "Status", "radio", ["Draft"=>"Draft", "Terbit"=>"Terbit"], false, $_POST["status"] ?? $artikel["status"]);
$form->addField("tag", "Tag Artikel", "text", [], false, $_POST["tag"] ?? $artikel["tag"]);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $_POST["isi"] ?? $artikel["isi"]);
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan !== ""): ?><div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<?php $form->displayForm(); ?>

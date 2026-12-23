<?php
require_once __DIR__ . '/../../class/Form.php';
require_once __DIR__ . '/../../class/Database.php';

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $status = trim($_POST["status"] ?? "");
    $tag = trim($_POST["tag"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $kategori === "" || $isi === "") {
        $pesan = "Judul, kategori, dan isi wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $kategori, $status, $tag, $isi)) {
                header("Location: /Lab10Web/artikel/index?pesan=" . urlencode("Artikel berhasil ditambahkan."));
                exit;
            }
            $pesan = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan database. Periksa konfigurasi database.";
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $_POST["judul"] ?? "");
$form->addField("kategori", "Kategori", "select", ["Pemrograman"=>"Pemrograman", "Teknologi"=>"Teknologi", "Pendidikan"=>"Pendidikan"], true, $_POST["kategori"] ?? "");
$form->addField("status", "Status", "radio", ["Draft"=>"Draft", "Terbit"=>"Terbit"], false, $_POST["status"] ?? "Draft");
$form->addField("tag", "Tag Artikel", "text", [], false, $_POST["tag"] ?? "");
$form->addField("isi", "Isi Artikel", "textarea", [], true, $_POST["isi"] ?? "");
?>
<h2>Tambah Artikel</h2>
<p>Isi form berikut untuk menambahkan artikel baru.</p>
<?php if ($pesan !== ""): ?><div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<?php $form->displayForm(); ?>

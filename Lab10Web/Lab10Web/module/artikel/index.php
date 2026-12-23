<?php
require_once __DIR__ . '/../../class/Database.php';
$db = new Database();
$data = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<p>Halaman untuk melihat seluruh data artikel yang tersimpan di database.</p>
<a class="btn" href="/Lab10Web/artikel/tambah">+ Tambah Artikel</a>
<?php if (isset($_GET["pesan"])): ?>
    <div class="alert"><?= htmlspecialchars($_GET["pesan"], ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<div class="table-wrap">
<table>
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
    <?php if (count($data) > 0): ?>
        <?php foreach ($data as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <a class="btn" href="/Lab10Web/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
                <a class="btn btn-danger" href="/Lab10Web/artikel/hapus?id=<?= (int)$row["id"] ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="5">Belum ada data artikel.</td></tr>
    <?php endif; ?>
</table>
</div>

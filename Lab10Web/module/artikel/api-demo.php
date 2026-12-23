<h2>Demo Integrasi REST API</h2>
<p>Data artikel diambil dari endpoint JSON menggunakan Fetch API tanpa memuat ulang halaman.</p>
<?php if (!empty($_SESSION['user'])): ?>
<?php if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); } ?>
<section class="panel">
    <h3>Tambah Artikel melalui Fetch</h3>
    <form id="form-artikel">
        <div class="form-group"><label for="judul">Judul</label><input id="judul" type="text" maxlength="150" required></div>
        <div class="form-group"><label for="kategori">Kategori</label><select id="kategori"><option>Teknologi</option><option>Pemrograman</option><option>Pendidikan</option></select></div>
        <div class="form-group"><label for="status">Status</label><select id="status"><option>Draft</option><option>Terbit</option></select></div>
        <div class="form-group"><label for="tag">Tag</label><input id="tag" type="text"></div>
        <div class="form-group"><label for="isi">Isi Artikel</label><textarea id="isi" rows="5" required></textarea></div>
        <button class="btn" type="submit">Simpan Artikel</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</section>
<?php else: ?>
<div class="alert">Kamu sedang belum login. Daftar artikel bisa dilihat, tetapi untuk menambah atau menghapus artikel silakan <a href="/Lab10Web/auth/login">login</a>.</div>
<?php endif; ?>
<h3>Daftar Artikel dari API</h3>
<div id="daftar-artikel" aria-live="polite">Data akan dimuat...</div>
<script>window.API_LOGGED_IN = <?= !empty($_SESSION['user']) ? 'true' : 'false' ?>; window.API_CSRF_TOKEN = <?= !empty($_SESSION['csrf_token']) ? json_encode($_SESSION['csrf_token']) : 'null' ?>;</script>
<script src="/Lab10Web/assets/js/artikel-api.js" defer></script>

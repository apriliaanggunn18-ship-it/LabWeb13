<aside class="sidebar">
    <h3>Menu</h3>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab10Web/artikel/tambah">Tambah Artikel</a>
    <a href="/Lab10Web/artikel/api-demo">Demo REST API</a>
    <?php if (!empty($_SESSION['user'])): ?>
        <p class="user-info">Login: <?= htmlspecialchars($_SESSION['user']['nama'], ENT_QUOTES, 'UTF-8') ?></p>
        <a href="/Lab10Web/auth/logout">Logout</a>
    <?php else: ?>
        <a href="/Lab10Web/auth/login">Login</a>
        <a href="/Lab10Web/auth/register">Daftar Akun</a>
    <?php endif; ?>
</aside>

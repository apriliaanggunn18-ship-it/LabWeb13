<?php
require_once __DIR__ . '/../../class/Auth.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
    try { $auth = new Auth(); if ($auth->login($email, $password)) { header('Location: /Lab10Web/artikel/api-demo'); exit; } $pesan = 'Email atau password salah.'; }
    catch (Throwable $e) { error_log($e->getMessage()); $pesan = 'Login gagal. Pastikan database sudah dimigrasi.'; }
}
?>
<h2>Login</h2>
<?php if (isset($_GET['daftar'])): ?><div class="alert">Pendaftaran berhasil. Silakan login.</div><?php endif; ?>
<?php if ($pesan): ?><div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" class="form-data"><div class="form-group"><label>Email</label><input type="email" name="email" required></div><div class="form-group"><label>Password</label><input type="password" name="password" required></div><button class="btn">Login</button></form>
<p>Belum punya akun? <a href="/Lab10Web/auth/register">Daftar di sini</a>.</p>

<?php
require_once __DIR__ . '/../../class/Auth.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? ''); $email = trim($_POST['email'] ?? ''); $password = $_POST['password'] ?? '';
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $pesan = 'Nama dan email yang valid wajib diisi.';
    else { try { $auth = new Auth(); $hasil = $auth->register($nama, $email, $password); if ($hasil === true) { header('Location: /Lab10Web/auth/login?daftar=1'); exit; } $pesan = $hasil; } catch (Throwable $e) { error_log($e->getMessage()); $pesan = 'Pendaftaran gagal. Pastikan database sudah dimigrasi.'; } }
}
?>
<h2>Daftar Akun</h2><p>Buat akun agar dapat menggunakan fitur tambah dan hapus artikel melalui API.</p>
<?php if ($pesan): ?><div class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" class="form-data"><div class="form-group"><label>Nama</label><input type="text" name="nama" required></div><div class="form-group"><label>Email</label><input type="email" name="email" required></div><div class="form-group"><label>Password (minimal 6 karakter)</label><input type="password" name="password" minlength="6" required></div><button class="btn">Daftar</button></form>

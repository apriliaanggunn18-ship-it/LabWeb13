<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Hasil Form</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="content" style="max-width:800px;margin:30px auto">
<h2>Hasil Input Form</h2>
<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<p class="alert">Nama wajib diisi dan email harus valid.</p>';
    } else {
        echo "<p>Nama: " . e($nama) . "</p>";
        echo "<p>Email: " . e($email) . "</p>";
        echo "<p>Tanggal lahir: " . e($_POST["tanggal_lahir"] ?? "") . "</p>";
        echo "<p>Jenis kelamin: " . e($_POST["jenis_kelamin"] ?? "") . "</p>";
        echo "<p>Agama: " . e($_POST["agama"] ?? "") . "</p>";
        echo "<p>Hobi: " . e(implode(", ", $_POST["hobi"] ?? [])) . "</p>";
        echo "<p>Alamat: " . nl2br(e($_POST["alamat"] ?? "")) . "</p>";
    }
} else {
    echo "<p>Silakan isi form terlebih dahulu.</p>";
}
?>
<a class="btn" href="form_input.php">Kembali</a>
</main></body></html>

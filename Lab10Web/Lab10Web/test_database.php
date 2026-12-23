<?php
ob_start();
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "<h2>Koneksi database berhasil.</h2>";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");
        if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo $db->insertUser($nama, $email) ? "Data user berhasil ditambahkan." : "Data gagal ditambahkan.";
        } else {
            echo "Nama wajib diisi dan email harus valid.";
        }
    }

    $users = $db->getAllUsers();
    echo "<h3>Daftar User</h3><ul>";
    foreach ($users as $user) {
        echo "<li>" . htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") .
             " - " . htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") .
             " <a href='?hapus=" . (int)$user["id"] . "'>Hapus</a></li>";
    }
    echo "</ul>";

    if (isset($_GET["hapus"])) {
        $db->deleteUser((int)$_GET["hapus"]);
        header("Location: test_database.php");
        exit;
    }
} catch (Throwable $e) {
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8");
}
?>
<form method="post">
    <label>Nama</label><br><input type="text" name="nama" required><br>
    <label>Email</label><br><input type="email" name="email" required><br><br>
    <button type="submit">Tambah User</button>
</form>

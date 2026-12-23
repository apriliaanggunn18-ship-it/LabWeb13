<?php
require_once __DIR__ . '/class/Form.php';
$form = new Form("proses_form.php", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L"=>"Laki-laki", "P"=>"Perempuan"], true);
$form->addField("agama", "Agama", "select", ["Islam"=>"Islam", "Kristen"=>"Kristen", "Katolik"=>"Katolik", "Hindu"=>"Hindu", "Budha"=>"Budha"], true);
$form->addField("hobi", "Hobi", "checkbox", ["Membaca"=>"Membaca", "Coding"=>"Coding", "Traveling"=>"Traveling"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="content" style="max-width:800px;margin:30px auto">
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</main></body></html>

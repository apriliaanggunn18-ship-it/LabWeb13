<?php
ob_start();
session_start();

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php"
];

$routeKey = $module . "/" . $page;
include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Route yang diminta belum terdaftar.</p>";
}

include __DIR__ . "/template/footer.php";

<?php
require_once __DIR__ . '/../../class/Auth.php';
Auth::logout();
header('Location: /Lab10Web/artikel/api-demo');
exit;

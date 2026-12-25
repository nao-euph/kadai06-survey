<?php
// data フォルダは直接開けないので、写真だけをこのファイルから表示する
require __DIR__ . "/functions.php";

$name = $_GET["f"] ?? "";
$path = __DIR__ . "/data/" . (is_string($name) && is_photo_name($name) ? $name : "");

if (!is_file($path)) {
    http_response_code(404);
    exit;
}

header("Content-Type: image/jpeg");
header("X-Content-Type-Options: nosniff");
header("Content-Length: " . filesize($path));
header("Cache-Control: public, max-age=86400");
readfile($path);

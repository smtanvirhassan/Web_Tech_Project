<?php

$file = $_GET["file"] ?? "";
if (!is_string($file) || !preg_match("/^[a-f0-9]{32}\.(jpg|png)$/", $file)) {
    http_response_code(404);
    exit("Image not found.");
}

$path = __DIR__ . "/../uploads/" . $file;
if (!is_file($path)) {
    http_response_code(404);
    exit("Image not found.");
}

$mime = mime_content_type($path);
if ($mime !== "image/jpeg" && $mime !== "image/png") {
    http_response_code(403);
    exit("Forbidden.");
}

header("Content-Type: " . $mime);
header("X-Content-Type-Options: nosniff");
header("Content-Length: " . filesize($path));
readfile($path);

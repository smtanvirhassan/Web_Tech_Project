<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/User.php";

$username = textInput($_GET, "value");
if ($username === "" || strlen($username) > 50 ||
    !preg_match("/^[A-Za-z0-9_]{1,50}$/", $username)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid username."]);
    exit;
}

echo json_encode(["exists" => usernameExists($username)]);

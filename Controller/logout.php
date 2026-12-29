<?php
require_once __DIR__ . "/../auth.php";
postOnly();
$cookiePath = appCookiePath();
session_unset();
setcookie(session_name(), "", [
    "expires" => time() - 3600,
    "path" => $cookiePath,
    "httponly" => true,
    "samesite" => "Lax"
]);
session_destroy();
header("Location: " . appUrl("View/login.php"));
exit;

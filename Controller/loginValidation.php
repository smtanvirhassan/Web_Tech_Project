<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Authentication.php";

$username = textInput($_POST, "UserUsername");
$password = $_POST["UserPassword"] ?? "";
$account = null;

if (is_string($password) && $username !== "") {
    $account = authenticateUser($username, $password);
}

if (!$account) {
    $_SESSION["LoginError"] = "Wrong username or password.";
    $_SESSION["LoginUsername"] = $username;
    header("Location: " . appUrl("View/login.php"));
    exit;
}

$existingCart = $_SESSION["Cart"] ?? [];
$redirectAfter = $_SESSION["AfterLoginRedirect"] ?? "";

session_regenerate_id(true);
$_SESSION = [];
$_SESSION["LoggedInId"] = (int) $account["id"];
$_SESSION["LoggedInUsername"] = $account["username"];
$_SESSION["LoggedInName"] = $account["name"];
$_SESSION["Role"] = $account["role"];
$_SESSION["Cart"] = is_array($existingCart) ? $existingCart : [];

$cookiePath = appCookiePath();
if (isset($_POST["RememberUsername"])) {
    setcookie("RememberedUsername", $account["username"], [
        "expires" => time() + 86400 * 7,
        "path" => $cookiePath,
        "httponly" => true,
        "samesite" => "Lax"
    ]);
} else {
    setcookie("RememberedUsername", "", [
        "expires" => time() - 3600,
        "path" => $cookiePath,
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

if ($redirectAfter !== "" && $redirectAfter[0] === "/" &&
    strpos($redirectAfter, "//") !== 0 && strpos($redirectAfter, "://") === false) {
    header("Location: " . $redirectAfter);
    exit;
}
header("Location: " . appUrl("View/dashboard.php"));
exit;

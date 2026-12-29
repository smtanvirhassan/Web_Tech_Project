<?php

function appBasePath() {
    $docRoot = realpath($_SERVER["DOCUMENT_ROOT"] ?? "");
    $appRoot = realpath(__DIR__);
    if ($docRoot !== false && $appRoot !== false) {
        $docNorm = str_replace("\\", "/", rtrim($docRoot, "/\\"));
        $appNorm = str_replace("\\", "/", rtrim($appRoot, "/\\"));
        if (stripos($appNorm, $docNorm) === 0) {
            $rel = substr($appNorm, strlen($docNorm));
            return $rel === false ? "" : rtrim($rel, "/");
        }
    }
    return "";
}

function appUrl($path = "") {
    $base = appBasePath();
    $clean = ltrim((string) $path, "/");
    return $clean === "" ? ($base === "" ? "/" : $base . "/") : $base . "/" . $clean;
}

function appCookiePath() {
    $base = appBasePath();
    return $base === "" ? "/" : $base . "/";
}

if (session_status() === PHP_SESSION_NONE) {
    session_name("KenaKataBDSession");
    session_set_cookie_params([
        "path" => appCookiePath(),
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    session_start();
}

function csrfToken() {
    if (!isset($_SESSION["CsrfToken"])) {
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["CsrfToken"];
}

function checkCsrf() {
    $token = $_POST["csrf"] ?? "";
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die("Invalid form request. Reload the page and try again.");
    }
}

function requireLogin() {
    if (!isset($_SESSION["LoggedInId"])) {
        $_SESSION["LoginMessage"] = "Please log in to continue.";
        header("Location: " . appUrl("View/login.php"));
        exit;
    }
    header("Cache-Control: no-store");
}

function requireAdmin() {
    requireLogin();
    if (($_SESSION["Role"] ?? "") !== "admin") {
        http_response_code(403);
        die("Access denied.");
    }
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    checkCsrf();
}

function textInput($source, $key) {
    $value = $source[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function cartCount() {
    $cart = $_SESSION["Cart"] ?? [];
    $total = 0;
    if (is_array($cart)) {
        foreach ($cart as $qty) {
            $total += max(0, (int) $qty);
        }
    }
    return $total;
}

function productImageUrl($image) {
    $img = trim((string) $image);
    if ($img === "") {
        return "";
    }
    if (preg_match("#^https?://#i", $img)) {
        return $img;
    }
    return appUrl("Controller/image.php?file=" . rawurlencode($img));
}

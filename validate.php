<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/User.php";

$userName = textInput($_POST, "UserName");
$userUsername = textInput($_POST, "UserUsername");
$userEmail = textInput($_POST, "UserEmail");
$userPhone = textInput($_POST, "UserPhone");
$userPassword = $_POST["UserPassword"] ?? "";
$errors = [];

if ($userName === "" || strlen($userName) > 100 ||
    !preg_match("/^[\p{L} '-]+$/u", $userName)) {
    $errors["UserName"] = "Enter a valid name (letters, spaces, ' and -).";
}
if (!preg_match("/^[A-Za-z0-9_]{3,50}$/", $userUsername)) {
    $errors["UserUsername"] = "Use 3-50 letters, numbers or underscores.";
}
if (strlen($userEmail) > 254 || !filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
    $errors["UserEmail"] = "Enter a valid email address.";
}
if ($userPhone !== "" && !preg_match("/^01[0-9]{9}$/", $userPhone)) {
    $errors["UserPhone"] = "Mobile number must be 11 digits starting with 01.";
}
if (!is_string($userPassword) || strlen($userPassword) < 6 ||
    strlen($userPassword) > 72 || strpos($userPassword, "\0") !== false) {
    $errors["UserPassword"] = "Use a password of 6-72 bytes.";
}
if (!isset($errors["UserUsername"]) && usernameExists($userUsername)) {
    $errors["UserUsername"] = "Username already exists.";
}
if (!isset($errors["UserEmail"]) && emailExists($userEmail)) {
    $errors["UserEmail"] = "Email is already registered.";
}

$uploadedName = "";
$destination = "";
$photo = $_FILES["UserPhoto"] ?? null;
if ($photo !== null && $photo["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($photo["error"] !== UPLOAD_ERR_OK ||
        !is_string($photo["tmp_name"]) || !is_uploaded_file($photo["tmp_name"])) {
        $errors["UserPhoto"] = "Upload failed.";
    } elseif ($photo["size"] > 2 * 1024 * 1024) {
        $errors["UserPhoto"] = "Maximum size is 2 MB.";
    } else {
        $type = mime_content_type($photo["tmp_name"]);
        if ($type === "image/jpeg") {
            $extension = ".jpg";
        } elseif ($type === "image/png") {
            $extension = ".png";
        } else {
            $errors["UserPhoto"] = "Only JPG or PNG allowed.";
            $extension = "";
        }
        if (empty($errors) && $extension !== "") {
            $uploadedName = bin2hex(random_bytes(16)) . $extension;
            $destination = __DIR__ . "/../uploads/" . $uploadedName;
            if (!move_uploaded_file($photo["tmp_name"], $destination)) {
                $errors["UserPhoto"] = "Could not save photo.";
                $uploadedName = "";
            }
        }
    }
}

if (empty($errors)) {
    $hash = password_hash($userPassword, PASSWORD_DEFAULT);
    if (registerUser($userName, $userUsername, $userEmail, $userPhone, $hash, $uploadedName)) {
        $_SESSION["LoginMessage"] = "Registration successful. Please log in.";
        header("Location: " . appUrl("View/login.php"));
        exit;
    }
    if ($uploadedName !== "" && $destination !== "" && is_file($destination)) {
        unlink($destination);
    }
    $errors["Form"] = "Could not create account. Check username and email.";
}
require __DIR__ . "/../View/register.php";

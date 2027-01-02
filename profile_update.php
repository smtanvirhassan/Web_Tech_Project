<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/User.php";

$userId = (int) $_SESSION["LoggedInId"];
$user = getUserById($userId);
if (!$user) {
    die("Account no longer exists.");
}

$formType = textInput($_POST, "form_type");
$errors = [];
$pwErrors = [];

if ($formType === "password") {
    $currentPassword = $_POST["CurrentPassword"] ?? "";
    $newPassword = $_POST["NewPassword"] ?? "";
    $confirmPassword = $_POST["ConfirmPassword"] ?? "";

    $storedHash = getUserPasswordHash($userId);
    if (!is_string($currentPassword) || $storedHash === null ||
        !password_verify($currentPassword, $storedHash)) {
        $pwErrors["CurrentPassword"] = "Current password is incorrect.";
    }
    if (!is_string($newPassword) || strlen($newPassword) < 6 ||
        strlen($newPassword) > 72 || strpos($newPassword, "\0") !== false) {
        $pwErrors["NewPassword"] = "Use a new password of 6-72 bytes.";
    }
    if (!is_string($confirmPassword) || $newPassword !== $confirmPassword) {
        $pwErrors["ConfirmPassword"] = "New passwords do not match.";
    }

    if (empty($pwErrors)) {
        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        if (updateUserPassword($userId, $newHash)) {
            $_SESSION["ProfileMessage"] = "Password updated successfully.";
            header("Location: " . appUrl("View/profile.php"));
            exit;
        }
        $pwErrors["Form"] = "Could not update password.";
    }
    require __DIR__ . "/../View/profile.php";
    exit;
}

$name = textInput($_POST, "UserName");
$email = textInput($_POST, "UserEmail");
$phone = textInput($_POST, "UserPhone");
$avatar = $user["avatar"];
$uploadedName = "";
$destination = "";

if ($name === "" || strlen($name) > 100 || !preg_match("/^[\p{L} '-]+$/u", $name)) {
    $errors["UserName"] = "Enter a valid name (letters, spaces, ' and -).";
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["UserEmail"] = "Enter a valid email address.";
} elseif (emailExistsForOtherUser($email, $userId)) {
    $errors["UserEmail"] = "That email is already used by another account.";
}
if ($phone !== "" && !preg_match("/^01[0-9]{9}$/", $phone)) {
    $errors["UserPhone"] = "Mobile number must be 11 digits starting with 01.";
}

$photo = $_FILES["UserPhoto"] ?? null;
if ($photo !== null && $photo["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($photo["error"] !== UPLOAD_ERR_OK ||
        !is_string($photo["tmp_name"]) || !is_uploaded_file($photo["tmp_name"])) {
        $errors["UserPhoto"] = "Upload failed.";
    } elseif ($photo["size"] > 2 * 1024 * 1024) {
        $errors["UserPhoto"] = "Maximum size is 2 MB.";
    } else {
        $mime = mime_content_type($photo["tmp_name"]);
        if ($mime === "image/jpeg") {
            $ext = ".jpg";
        } elseif ($mime === "image/png") {
            $ext = ".png";
        } else {
            $errors["UserPhoto"] = "Only JPG or PNG allowed.";
            $ext = "";
        }
        if (empty($errors) && $ext !== "") {
            $uploadedName = bin2hex(random_bytes(16)) . $ext;
            $destination = __DIR__ . "/../uploads/" . $uploadedName;
            if (!move_uploaded_file($photo["tmp_name"], $destination)) {
                $errors["UserPhoto"] = "Could not save photo.";
                $uploadedName = "";
            } else {
                $avatar = $uploadedName;
            }
        }
    }
}

if (empty($errors)) {
    if (updateUserProfile($userId, $name, $email, $phone, $avatar)) {
        $_SESSION["LoggedInName"] = $name;
        $_SESSION["ProfileMessage"] = "Profile updated successfully.";
        header("Location: " . appUrl("View/profile.php"));
        exit;
    }
    if ($uploadedName !== "" && $destination !== "" && is_file($destination)) {
        unlink($destination);
    }
    $errors["Form"] = "Could not update profile.";
}
require __DIR__ . "/../View/profile.php";

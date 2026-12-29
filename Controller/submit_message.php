<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Message.php";

$name = textInput($_POST, "name");
$email = textInput($_POST, "email");
$topic = textInput($_POST, "topic");
$message = textInput($_POST, "message");
$allowedTopics = ["myorder", "delivery", "issue", "other"];

if ($name === "" || strlen($name) > 100) {
    $_SESSION["ContactError"] = "Please enter your name.";
} elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["ContactError"] = "Please enter a valid email address.";
} elseif (!in_array($topic, $allowedTopics, true)) {
    $_SESSION["ContactError"] = "Please select a valid topic.";
} elseif ($message === "" || strlen($message) > 1000) {
    $_SESSION["ContactError"] = "Please type your message (max 1000 characters).";
} elseif (saveContactMessage($name, $email, $topic, $message)) {
    $_SESSION["ContactSuccess"] = "Thank you, " . $name . "! Your message has been saved.";
} else {
    $_SESSION["ContactError"] = "Could not send message right now.";
}

header("Location: " . appUrl("Tanvir/index.php#contact"));
exit;

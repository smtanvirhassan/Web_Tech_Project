<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Message.php";

$message = textInput($_POST, "feedback");
$location = textInput($_POST, "location");
$userId = isset($_SESSION["LoggedInId"]) ? (int) $_SESSION["LoggedInId"] : null;

if ($message === "" || strlen($message) > 500) {
    $_SESSION["FeedbackError"] = "Please write your feedback (max 500 characters).";
} elseif ($location === "" || strlen($location) > 100) {
    $_SESSION["FeedbackError"] = "Please enter your location.";
} elseif (saveFeedback($userId, $message, $location)) {
    $_SESSION["FeedbackSuccess"] = "Thank you for your feedback from " . $location . "!";
} else {
    $_SESSION["FeedbackError"] = "Could not save feedback right now.";
}

header("Location: " . appUrl("Tanvir/index.php#feedback-section"));
exit;

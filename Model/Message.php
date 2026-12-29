<?php
require_once __DIR__ . "/Database.php";

function saveFeedback($userId, $message, $location) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO feedback (user_id, message, location) VALUES (?, ?, ?)"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("iss", $userId, $message, $location);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getAllFeedback() {
    global $conn;
    $result = $conn->query(
        "SELECT f.id, f.message, f.location, f.created_at, u.username
         FROM feedback f
         LEFT JOIN users u ON u.id = f.user_id
         ORDER BY f.id DESC"
    );
    if (!$result) {
        http_response_code(500);
        die("Database operation failed.");
    }
    return $result;
}

function saveContactMessage($name, $email, $topic, $message) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, topic, message)
         VALUES (?, ?, ?, ?)"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("ssss", $name, $email, $topic, $message);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getAllContactMessages() {
    global $conn;
    $result = $conn->query(
        "SELECT id, name, email, topic, message, status, created_at
         FROM contact_messages
         ORDER BY id DESC"
    );
    if (!$result) {
        http_response_code(500);
        die("Database operation failed.");
    }
    return $result;
}

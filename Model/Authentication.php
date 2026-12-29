<?php
require_once __DIR__ . "/Database.php";

function authenticateUser($username, $password) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, username, email, phone, password_hash, role, avatar
         FROM users WHERE username = ?"
    );
    if (!$stmt) { return null; }
    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result = $stmt->get_result();
    $account = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    if ($account && password_verify($password, $account["password_hash"])) {
        return $account;
    }
    return null;
}

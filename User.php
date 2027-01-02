<?php
require_once __DIR__ . "/Database.php";

function registerUser($name, $username, $email, $phone, $hash, $avatar) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO users (name, username, email, phone, password_hash, avatar)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("ssssss", $name, $username, $email, $phone, $hash, $avatar);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function usernameExists($username) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    if (!$stmt) { return true; }
    $stmt->bind_param("s", $username);
    if (!$stmt->execute()) {
        $stmt->close();
        return true;
    }
    $result = $stmt->get_result();
    $exists = $result ? ($result->num_rows > 0) : true;
    $stmt->close();
    return $exists;
}

function emailExists($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$stmt) { return true; }
    $stmt->bind_param("s", $email);
    if (!$stmt->execute()) {
        $stmt->close();
        return true;
    }
    $result = $stmt->get_result();
    $exists = $result ? ($result->num_rows > 0) : true;
    $stmt->close();
    return $exists;
}

function getUserById($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, name, username, email, phone, role, avatar, created_at
         FROM users WHERE id = ?"
    );
    if (!$stmt) { return null; }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $user;
}

function getAllCustomers() {
    global $conn;
    $result = $conn->query(
        "SELECT id, name, username, email, phone, created_at
         FROM users WHERE role = 'customer' ORDER BY id DESC"
    );
    if (!$result) {
        http_response_code(500);
        die("Database operation failed.");
    }
    return $result;
}

function emailExistsForOtherUser($email, $userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id <> ?");
    if (!$stmt) { return true; }
    $stmt->bind_param("si", $email, $userId);
    if (!$stmt->execute()) {
        $stmt->close();
        return true;
    }
    $result = $stmt->get_result();
    $exists = $result ? ($result->num_rows > 0) : true;
    $stmt->close();
    return $exists;
}

function updateUserProfile($userId, $name, $email, $phone, $avatar) {
    global $conn;
    $stmt = $conn->prepare(
        "UPDATE users SET name = ?, email = ?, phone = ?, avatar = ? WHERE id = ?"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("ssssi", $name, $email, $phone, $avatar, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getUserPasswordHash($userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
    if (!$stmt) { return null; }
    $stmt->bind_param("i", $userId);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $row ? $row["password_hash"] : null;
}

function updateUserPassword($userId, $newHash) {
    global $conn;
    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    if (!$stmt) { return false; }
    $stmt->bind_param("si", $newHash, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

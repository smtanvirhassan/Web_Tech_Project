<?php
require_once __DIR__ . "/Database.php";

function addToWishlist($userId, $productId) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("ii", $userId, $productId);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function removeFromWishlist($userId, $productId) {
    global $conn;
    $stmt = $conn->prepare(
        "DELETE FROM wishlist WHERE user_id = ? AND product_id = ?"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param("ii", $userId, $productId);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getWishlistByUser($userId) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT w.id AS wishlist_id, w.created_at,
                p.id, p.slug, p.name, p.price, p.image, p.stock,
                c.name AS category_name
         FROM wishlist w
         JOIN products p ON p.id = w.product_id
         JOIN categories c ON c.id = p.category_id
         WHERE w.user_id = ?
         ORDER BY w.id DESC"
    );
    if (!$stmt) {
        http_response_code(500);
        die("Database operation failed.");
    }
    $stmt->bind_param("i", $userId);
    if (!$stmt->execute()) {
        $stmt->close();
        http_response_code(500);
        die("Database operation failed.");
    }
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}

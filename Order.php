<?php
require_once __DIR__ . "/Database.php";

function createOrder($orderData, $items) {
    global $conn;
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "INSERT INTO orders
         (user_id, full_name, email, phone, division, address, delivery_fee,
          payment_method, wallet_number, trx_id, card_last4, coupon_code,
          subtotal, cash_fee, discount, total)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        $conn->rollback();
        return 0;
    }

    $stmt->bind_param(
        "isssssdsssssdddd",
        $orderData["user_id"],
        $orderData["full_name"],
        $orderData["email"],
        $orderData["phone"],
        $orderData["division"],
        $orderData["address"],
        $orderData["delivery_fee"],
        $orderData["payment_method"],
        $orderData["wallet_number"],
        $orderData["trx_id"],
        $orderData["card_last4"],
        $orderData["coupon_code"],
        $orderData["subtotal"],
        $orderData["cash_fee"],
        $orderData["discount"],
        $orderData["total"]
    );
    if (!$stmt->execute()) {
        $stmt->close();
        $conn->rollback();
        return 0;
    }
    $orderId = (int) $conn->insert_id;
    $stmt->close();

    $itemStmt = $conn->prepare(
        "INSERT INTO order_items
         (order_id, product_id, product_name, unit_price, quantity, line_total)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    if (!$itemStmt) {
        $conn->rollback();
        return 0;
    }

    foreach ($items as $item) {
        $itemStmt->bind_param(
            "iisdid",
            $orderId,
            $item["product_id"],
            $item["product_name"],
            $item["unit_price"],
            $item["quantity"],
            $item["line_total"]
        );
        if (!$itemStmt->execute()) {
            $itemStmt->close();
            $conn->rollback();
            return 0;
        }
    }
    $itemStmt->close();

    $conn->commit();
    return $orderId;
}

function getOrdersByUser($userId) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, full_name, division, payment_method, subtotal,
                delivery_fee, cash_fee, discount, total, status, created_at
         FROM orders
         WHERE user_id = ?
         ORDER BY id DESC"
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

function getAllOrders() {
    global $conn;
    $result = $conn->query(
        "SELECT o.id, o.full_name, o.phone, o.division, o.payment_method,
                o.trx_id, o.card_last4, o.coupon_code, o.total, o.status,
                o.created_at, u.username
         FROM orders o
         JOIN users u ON u.id = o.user_id
         ORDER BY o.id DESC"
    );
    if (!$result) {
        http_response_code(500);
        die("Database operation failed.");
    }
    return $result;
}

function updateOrderStatus($orderId, $status) {
    global $conn;
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if (!$stmt) { return false; }
    $stmt->bind_param("si", $status, $orderId);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function getOrderItems($orderId) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT product_name, unit_price, quantity, line_total
         FROM order_items WHERE order_id = ? ORDER BY id"
    );
    if (!$stmt) { return []; }
    $stmt->bind_param("i", $orderId);
    if (!$stmt->execute()) {
        $stmt->close();
        return [];
    }
    $result = $stmt->get_result();
    $rows = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
    $stmt->close();
    return $rows;
}

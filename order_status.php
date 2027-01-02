<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Order.php";

$orderId = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
$status = textInput($_POST, "status");
$allowed = ["pending", "confirmed", "delivered", "cancelled"];

if (!$orderId || $orderId <= 0 || !in_array($status, $allowed, true)) {
    $_SESSION["DashboardMessage"] = "Invalid order update request.";
} elseif (updateOrderStatus($orderId, $status)) {
    $_SESSION["DashboardMessage"] = "Order #" . $orderId . " updated to " . $status . ".";
} else {
    $_SESSION["DashboardMessage"] = "Could not update order status.";
}

header("Location: " . appUrl("View/dashboard.php"));
exit;

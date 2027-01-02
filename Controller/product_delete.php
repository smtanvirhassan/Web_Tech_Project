<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Product.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    die("Invalid product ID.");
}
if (!getProductById($id)) {
    die("Product not found.");
}

if (deleteProduct($id)) {
    $_SESSION["DashboardMessage"] = "Product deleted.";
} else {
    $_SESSION["DashboardMessage"] = "Could not delete product.";
}
header("Location: " . appUrl("View/dashboard.php"));
exit;

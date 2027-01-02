<?php
require_once __DIR__ . "/../auth.php";
postOnly();
require_once __DIR__ . "/../Model/Product.php";

if (!isset($_SESSION["Cart"]) || !is_array($_SESSION["Cart"])) {
    $_SESSION["Cart"] = [];
}

$action = textInput($_POST, "action");
$productId = filter_var($_POST["product_id"] ?? 0, FILTER_VALIDATE_INT);
$qty = filter_var($_POST["quantity"] ?? 1, FILTER_VALIDATE_INT);
$returnTo = textInput($_POST, "return_to");

$safeReturn = appUrl("Sajid/index.php");
if ($returnTo !== "" && $returnTo[0] === "/" &&
    strpos($returnTo, "//") !== 0 && strpos($returnTo, "://") === false) {
    $safeReturn = $returnTo;
}

if ($action === "clear") {
    $_SESSION["Cart"] = [];
    $_SESSION["CartMessage"] = "Cart cleared.";
    header("Location: " . $safeReturn);
    exit;
}

if (!$productId || $productId <= 0) {
    $_SESSION["CartError"] = "Invalid product.";
    header("Location: " . $safeReturn);
    exit;
}

$product = getProductById($productId);
if (!$product) {
    unset($_SESSION["Cart"][$productId]);
    $_SESSION["CartError"] = "Product not found.";
    header("Location: " . $safeReturn);
    exit;
}

if ($action === "add") {
    $addQty = ($qty && $qty > 0) ? min($qty, 20) : 1;
    $current = (int) ($_SESSION["Cart"][$productId] ?? 0);
    $newQty = min($current + $addQty, max(1, (int) $product["stock"]));
    $_SESSION["Cart"][$productId] = $newQty;
    $_SESSION["CartMessage"] = $product["name"] . " added to cart.";
} elseif ($action === "update") {
    if (!$qty || $qty <= 0) {
        unset($_SESSION["Cart"][$productId]);
        $_SESSION["CartMessage"] = $product["name"] . " removed from cart.";
    } else {
        $newQty = min($qty, max(1, (int) $product["stock"]));
        $_SESSION["Cart"][$productId] = $newQty;
        $_SESSION["CartMessage"] = "Quantity updated.";
    }
} elseif ($action === "remove") {
    unset($_SESSION["Cart"][$productId]);
    $_SESSION["CartMessage"] = $product["name"] . " removed from cart.";
} else {
    $_SESSION["CartError"] = "Unknown cart action.";
}

header("Location: " . $safeReturn);
exit;

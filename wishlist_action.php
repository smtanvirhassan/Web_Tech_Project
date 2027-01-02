<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/Product.php";
require_once __DIR__ . "/../Model/Wishlist.php";

$userId = (int) $_SESSION["LoggedInId"];
$action = textInput($_POST, "action");
$productId = filter_var($_POST["product_id"] ?? 0, FILTER_VALIDATE_INT);
$returnTo = textInput($_POST, "return_to");

$safeReturn = appUrl("View/wishlist.php");
if ($returnTo !== "" && $returnTo[0] === "/" &&
    strpos($returnTo, "//") !== 0 && strpos($returnTo, "://") === false) {
    $safeReturn = $returnTo;
}

if (!$productId || $productId <= 0) {
    $_SESSION["WishlistError"] = "Invalid product.";
    header("Location: " . $safeReturn);
    exit;
}

$product = getProductById($productId);
if (!$product) {
    removeFromWishlist($userId, $productId);
    $_SESSION["WishlistError"] = "Product not found.";
    header("Location: " . $safeReturn);
    exit;
}

if ($action === "add") {
    if (addToWishlist($userId, $productId)) {
        $_SESSION["WishlistMessage"] = $product["name"] . " saved to wishlist.";
    } else {
        $_SESSION["WishlistError"] = "Could not save item to wishlist.";
    }
} elseif ($action === "save_from_cart") {
    if (addToWishlist($userId, $productId)) {
        unset($_SESSION["Cart"][$productId]);
        $_SESSION["CartMessage"] = $product["name"] . " moved to your wishlist.";
    } else {
        $_SESSION["CartError"] = "Could not move item to wishlist.";
    }
    header("Location: " . appUrl("Sajid/index.php"));
    exit;
} elseif ($action === "move_to_cart") {
    if ((int) $product["stock"] <= 0) {
        $_SESSION["WishlistError"] = "Sorry, " . $product["name"] . " is out of stock.";
    } else {
        if (!isset($_SESSION["Cart"]) || !is_array($_SESSION["Cart"])) {
            $_SESSION["Cart"] = [];
        }
        $current = (int) ($_SESSION["Cart"][$productId] ?? 0);
        $_SESSION["Cart"][$productId] = min($current + 1, (int) $product["stock"]);
        removeFromWishlist($userId, $productId);
        $_SESSION["CartMessage"] = $product["name"] . " moved to cart.";
        header("Location: " . appUrl("Sajid/index.php"));
        exit;
    }
} elseif ($action === "remove") {
    if (removeFromWishlist($userId, $productId)) {
        $_SESSION["WishlistMessage"] = $product["name"] . " removed from wishlist.";
    } else {
        $_SESSION["WishlistError"] = "Could not remove item.";
    }
} else {
    $_SESSION["WishlistError"] = "Unknown wishlist action.";
}

header("Location: " . $safeReturn);
exit;

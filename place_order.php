<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
postOnly();
require_once __DIR__ . "/../Model/Product.php";
require_once __DIR__ . "/../Model/Order.php";

$cart = $_SESSION["Cart"] ?? [];
if (!is_array($cart) || empty($cart)) {
    $_SESSION["CartError"] = "Your cart is empty.";
    header("Location: " . appUrl("Sajid/index.php"));
    exit;
}

$fullName = textInput($_POST, "full_name");
$email = textInput($_POST, "email");
$phone = textInput($_POST, "phone");
$division = textInput($_POST, "division");
$address = textInput($_POST, "address");
$delivery = textInput($_POST, "delivery");
$payment = textInput($_POST, "payment");
$walletNumber = textInput($_POST, "wallet_number");
$trxId = textInput($_POST, "trx_id");
$cardName = textInput($_POST, "card_name");
$cardNumber = textInput($_POST, "card_number");
$expiry = textInput($_POST, "expiry");
$cvv = textInput($_POST, "cvv");
$coupon = strtoupper(textInput($_POST, "coupon_code"));
$terms = $_POST["terms"] ?? "";

$divisions = ["Dhaka", "Chattogram", "Rajshahi", "Khulna", "Sylhet", "Barishal", "Rangpur", "Mymensingh"];
$errors = [];

if (strlen($fullName) < 3 || strlen($fullName) > 100) {
    $errors[] = "Enter your full name (at least 3 characters).";
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}
if (!preg_match("/^01[0-9]{9}$/", $phone)) {
    $errors[] = "Mobile number must be 11 digits starting with 01.";
}
if (!in_array($division, $divisions, true)) {
    $errors[] = "Select a valid division.";
}
if (strlen($address) < 10 || strlen($address) > 500) {
    $errors[] = "Enter your full delivery address (at least 10 characters).";
}
if (!in_array($delivery, ["60", "130"], true)) {
    $errors[] = "Select a valid delivery option.";
}
if (!in_array($payment, ["bkash", "nagad", "card", "cod"], true)) {
    $errors[] = "Select a valid payment method.";
}

$savedWallet = "";
$savedTrx = "";
$cardLast4 = "";

if ($payment === "bkash" || $payment === "nagad") {
    if (!preg_match("/^01[0-9]{9}$/", $walletNumber)) {
        $errors[] = "Enter the 11-digit bKash/Nagad number you paid from.";
    }
    if (!preg_match("/^[A-Za-z0-9]{8,50}$/", $trxId)) {
        $errors[] = "Enter a valid Transaction ID (8-50 letters/numbers).";
    }
    $savedWallet = $walletNumber;
    $savedTrx = strtoupper($trxId);
} elseif ($payment === "card") {
    if ($cardName === "" || strlen($cardName) > 100) {
        $errors[] = "Enter the name on the card.";
    }
    if (!preg_match("/^[0-9]{16}$/", $cardNumber)) {
        $errors[] = "Card number must be 16 digits.";
    }
    if (!preg_match("/^(0[1-9]|1[0-2])\/[0-9]{2}$/", $expiry)) {
        $errors[] = "Card expiry must be in MM/YY format.";
    }
    if (!preg_match("/^[0-9]{3}$/", $cvv)) {
        $errors[] = "CVV must be 3 digits.";
    }

    if (preg_match("/^[0-9]{16}$/", $cardNumber)) {
        $cardLast4 = substr($cardNumber, -4);
    }
}

if ($terms !== "yes") {
    $errors[] = "Please agree to the terms and return policy.";
}

$productMap = getProductsByIds(array_keys($cart));
$orderItems = [];
$subtotal = 0.0;

foreach ($cart as $pid => $qty) {
    $pid = (int) $pid;
    $qty = (int) $qty;
    if ($qty > 0 && isset($productMap[$pid])) {
        $prod = $productMap[$pid];
        $unitPrice = (float) $prod["price"];
        $lineTotal = $unitPrice * $qty;
        $subtotal += $lineTotal;
        $orderItems[] = [
            "product_id" => $pid,
            "product_name" => $prod["name"],
            "unit_price" => $unitPrice,
            "quantity" => $qty,
            "line_total" => $lineTotal
        ];
    }
}

if (empty($orderItems)) {
    $errors[] = "No valid products remain in your cart.";
}

$deliveryFee = ($delivery === "130") ? 130.0 : 60.0;
$cashFee = ($payment === "cod") ? 30.0 : 0.0;
$appliedCoupon = "";
$discount = 0.0;

if ($coupon === "SAVE10") {
    $appliedCoupon = "SAVE10";
    $discount = round($subtotal * 0.10);
} elseif ($coupon === "WELCOME50") {
    $appliedCoupon = "WELCOME50";
    $discount = min(50.0, $subtotal);
} elseif ($coupon !== "") {
    $errors[] = "Invalid promo code. Leave blank or use SAVE10 / WELCOME50.";
}

$total = max(0.0, $subtotal + $deliveryFee + $cashFee - $discount);

if (empty($errors)) {
    $orderId = createOrder([
        "user_id" => (int) $_SESSION["LoggedInId"],
        "full_name" => $fullName,
        "email" => $email,
        "phone" => $phone,
        "division" => $division,
        "address" => $address,
        "delivery_fee" => $deliveryFee,
        "payment_method" => $payment,
        "wallet_number" => $savedWallet,
        "trx_id" => $savedTrx,
        "card_last4" => $cardLast4,
        "coupon_code" => $appliedCoupon,
        "subtotal" => $subtotal,
        "cash_fee" => $cashFee,
        "discount" => $discount,
        "total" => $total
    ], $orderItems);

    if ($orderId > 0) {
        $_SESSION["Cart"] = [];
        unset($_SESSION["AfterLoginRedirect"]);
        $_SESSION["DashboardMessage"] = "Order #" . $orderId . " placed! Total: BDT " . number_format($total, 2) . ". Thank you for shopping at KenaKata BD.";
        header("Location: " . appUrl("View/dashboard.php"));
        exit;
    }
    $errors[] = "Could not save your order. Please try again.";
}

require __DIR__ . "/../Siam/index.php";

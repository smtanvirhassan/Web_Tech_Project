<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Product.php";
require_once __DIR__ . "/../Model/User.php";

if (!isset($_SESSION["LoggedInId"])) {
    $_SESSION["AfterLoginRedirect"] = appUrl("Siam/index.php");
    $_SESSION["LoginMessage"] = "Please log in to complete your order.";
    header("Location: " . appUrl("View/login.php"));
    exit;
}

$user = getUserById($_SESSION["LoggedInId"]);
$cart = $_SESSION["Cart"] ?? [];
if (!is_array($cart)) {
    $cart = [];
}

$productMap = getProductsByIds(array_keys($cart));
$cartItems = [];
$subtotal = 0.0;

foreach ($cart as $pid => $qty) {
    $pid = (int) $pid;
    $qty = (int) $qty;
    if ($qty > 0 && isset($productMap[$pid])) {
        $prod = $productMap[$pid];
        $lineTotal = (float) $prod["price"] * $qty;
        $subtotal += $lineTotal;
        $cartItems[] = [
            "id" => $pid,
            "name" => $prod["name"],
            "price" => (float) $prod["price"],
            "quantity" => $qty,
            "line_total" => $lineTotal,
            "image" => productImageUrl($prod["image"])
        ];
    }
}

$errors = $errors ?? [];
$fullName = $fullName ?? ($user["name"] ?? "");
$email = $email ?? ($user["email"] ?? "");
$phone = $phone ?? ($user["phone"] ?? "");
$division = $division ?? "";
$address = $address ?? "";
$delivery = $delivery ?? "60";
$payment = $payment ?? "bkash";
$walletNumber = $walletNumber ?? "";
$trxId = $trxId ?? "";
$coupon = $coupon ?? "";

$divisions = ["Dhaka", "Chattogram", "Rajshahi", "Khulna", "Sylhet", "Barishal", "Rangpur", "Mymensingh"];

$pageTitle = "Checkout & Payment - KenaKata BD";
$extraCss = [appUrl("Siam/style.css")];
$mainClass = "kk-main-full";
require __DIR__ . "/../View/header.php";
?>

<div class="topbar">
    <h1><a href="<?= e(appUrl("Tanvir/index.php")) ?>">KenakataBD - Payment</a></h1>
</div>

<?php if (empty($cartItems)) { ?>
    <div style="max-width:600px;margin:40px auto;background:#fff;padding:24px;border:1px solid #ccc;text-align:center;">
        <h2>Your cart is empty</h2>
        <p>Add items from our shop before checking out.</p>
        <a href="<?= e(appUrl("Abir/Products.php")) ?>"><button type="button">Go to Shop</button></a>
    </div>
<?php } else { ?>
    <form action="<?= e(appUrl("Controller/place_order.php")) ?>" method="post" onsubmit="return validateCheckout()">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

        <div class="container" style="max-width:100%;flex-wrap:wrap;">

            <div class="left" style="flex:1 1 520px;width:auto;">
                <?php if (!empty($errors)) { ?>
                    <div class="box" style="border-color:#b00020;background:#fff5f5;">
                        <strong style="color:#b00020;">Please fix the following:</strong>
                        <ul>
                            <?php foreach ($errors as $err) { ?>
                                <li class="error"><?= e($err) ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } ?>

                <div class="box">
                    <h2>Delivery Details</h2>
                    <table>
                        <tr>
                            <td><label for="name">Full Name *</label></td>
                            <td><input type="text" id="name" name="full_name" maxlength="100" value="<?= e($fullName) ?>" placeholder="Enter Full Name" required></td>
                        </tr>
                        <tr>
                            <td><label for="email">Email *</label></td>
                            <td><input type="email" id="email" name="email" maxlength="254" value="<?= e($email) ?>" placeholder="you@example.com" required></td>
                        </tr>
                        <tr>
                            <td><label for="phone">Mobile *</label></td>
                            <td><input type="text" id="phone" name="phone" maxlength="11" value="<?= e($phone) ?>" placeholder="01XXXXXXXXX" required></td>
                        </tr>
                        <tr>
                            <td><label for="division">Division *</label></td>
                            <td>
                                <select id="division" name="division" required>
                                    <option value="">Select division</option>
                                    <?php foreach ($divisions as $div) { ?>
                                        <option value="<?= e($div) ?>" <?php if ($division === $div) echo "selected"; ?>>
                                            <?= e($div) ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label for="address">Address *</label></td>
                            <td><textarea id="address" name="address" rows="3" maxlength="500" placeholder="House, road, area" required><?= e($address) ?></textarea></td>
                        </tr>
                        <tr>
                            <td>Delivery</td>
                            <td>
                                <label><input type="radio" name="delivery" value="60" onclick="calculateTotal()" <?php if ($delivery !== "130") echo "checked"; ?>> Standard (3-5 days) - 60 Tk</label><br>
                                <label><input type="radio" name="delivery" value="130" onclick="calculateTotal()" <?php if ($delivery === "130") echo "checked"; ?>> Express (next day) - 130 Tk</label>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="box">
                    <h2>Payment Method</h2>
                    <label><input type="radio" name="payment" value="bkash" onclick="showPayment()" <?php if ($payment === "bkash") echo "checked"; ?>> bKash</label>
                    <label><input type="radio" name="payment" value="nagad" onclick="showPayment()" <?php if ($payment === "nagad") echo "checked"; ?>> Nagad</label>
                    <label><input type="radio" name="payment" value="card" onclick="showPayment()" <?php if ($payment === "card") echo "checked"; ?>> Card (demo)</label>
                    <label><input type="radio" name="payment" value="cod" onclick="showPayment()" <?php if ($payment === "cod") echo "checked"; ?>> Cash on Delivery</label>

                    <div id="walletBox" class="paybox">
                        <p id="walletText"></p>
                        <table>
                            <tr>
                                <td><label for="walletNumber">Your number</label></td>
                                <td><input type="text" id="walletNumber" name="wallet_number" value="<?= e($walletNumber) ?>" placeholder="01XXXXXXXXX" maxlength="11"></td>
                            </tr>
                            <tr>
                                <td><label for="trxId">Transaction ID</label></td>
                                <td><input type="text" id="trxId" name="trx_id" value="<?= e($trxId) ?>" placeholder="9K4D7XQ2LM" maxlength="50"></td>
                            </tr>
                        </table>
                    </div>

                    <div id="cardBox" class="paybox" style="display:none;">
                        <p><small>Demo only — only the last 4 digits are saved. Never store real card numbers or CVV.</small></p>
                        <table>
                            <tr>
                                <td><label for="cardName">Name on card</label></td>
                                <td><input type="text" id="cardName" name="card_name" maxlength="100"></td>
                            </tr>
                            <tr>
                                <td><label for="cardNumber">Card number</label></td>
                                <td><input type="text" id="cardNumber" name="card_number" placeholder="16 digits" maxlength="16"></td>
                            </tr>
                            <tr>
                                <td><label for="expiry">Expiry</label></td>
                                <td><input type="text" id="expiry" name="expiry" placeholder="MM/YY" maxlength="5"></td>
                            </tr>
                            <tr>
                                <td><label for="cvv">CVV</label></td>
                                <td><input type="password" id="cvv" name="cvv" placeholder="3 digits" maxlength="3"></td>
                            </tr>
                        </table>
                    </div>

                    <div id="codBox" class="paybox" style="display:none;">
                        <p>Pay the courier when your order arrives. Cash handling fee: 30 Tk.</p>
                    </div>

                    <br>
                    <label>
                        <input type="checkbox" id="terms" name="terms" value="yes" required>
                        I agree to the terms and return policy
                    </label>
                </div>
            </div>

            <div class="right" style="flex:1 1 340px;width:auto;">
                <div class="box">
                    <h2>Order Summary</h2>
                    <table border="1" class="itemTable">
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                        </tr>
                        <?php foreach ($cartItems as $item) { ?>
                            <tr>
                                <td>
                                    <?php if ($item["image"] !== "") { ?>
                                        <img src="<?= e($item["image"]) ?>" width="36" height="36" alt="" style="vertical-align:middle;object-fit:cover;">
                                    <?php } ?>
                                    <?= e($item["name"]) ?>
                                </td>
                                <td><?= e($item["quantity"]) ?></td>
                                <td><?= e(number_format($item["line_total"], 0)) ?></td>
                            </tr>
                        <?php } ?>
                    </table>

                    <br>
                    <input type="text" id="coupon" name="coupon_code" value="<?= e($coupon) ?>" placeholder="Promo code (SAVE10 / WELCOME50)">
                    <button type="button" onclick="applyCoupon()">Apply</button>
                    <p id="couponMsg"></p>

                    <p>Subtotal: <span id="subtotal"><?= e(number_format($subtotal, 0, ".", "")) ?></span> Tk</p>
                    <p>Delivery: <span id="shipping">60</span> Tk</p>
                    <p id="feeRow" style="display:none;">Cash handling: 30 Tk</p>
                    <p id="discountRow" style="display:none;">Discount: -<span id="discount">0</span> Tk</p>
                    <h3>Total: <span id="total"><?= e(number_format($subtotal + 60, 0, ".", "")) ?></span> Tk</h3>

                    <button type="submit" class="payBtn">Place Order</button>
                    <p style="text-align:center;margin-top:10px;">
                        <a href="<?= e(appUrl("Sajid/index.php")) ?>">&larr; Back to Cart</a>
                    </p>
                </div>
            </div>
        </div>
    </form>

    <script>
    const BASE_SUBTOTAL = <?= json_encode((float) $subtotal) ?>;
    let appliedCoupon = <?= json_encode(strtoupper($coupon)) ?>;

    function calculateTotal() {
        let shippingEl = document.querySelector('input[name="delivery"]:checked');
        let methodEl = document.querySelector('input[name="payment"]:checked');
        let shipping = shippingEl ? Number(shippingEl.value) : 60;
        let method = methodEl ? methodEl.value : "bkash";

        let fee = (method === "cod") ? 30 : 0;
        let discount = 0;
        if (appliedCoupon === "SAVE10") {
            discount = Math.round(BASE_SUBTOTAL * 0.1);
        } else if (appliedCoupon === "WELCOME50") {
            discount = Math.min(50, BASE_SUBTOTAL);
        }

        let total = Math.max(0, BASE_SUBTOTAL + shipping + fee - discount);
        document.getElementById("subtotal").textContent = Math.round(BASE_SUBTOTAL);
        document.getElementById("shipping").textContent = shipping;
        document.getElementById("discount").textContent = discount;
        document.getElementById("total").textContent = total;
        document.getElementById("feeRow").style.display = fee > 0 ? "block" : "none";
        document.getElementById("discountRow").style.display = discount > 0 ? "block" : "none";
    }

    function applyCoupon() {
        let code = document.getElementById("coupon").value.trim().toUpperCase();
        let msg = document.getElementById("couponMsg");
        if (code === "SAVE10" || code === "WELCOME50") {
            appliedCoupon = code;
            document.getElementById("coupon").value = code;
            msg.style.color = "green";
            msg.textContent = "Code " + code + " applied.";
        } else {
            appliedCoupon = "";
            msg.style.color = "red";
            msg.textContent = "This code is not valid.";
        }
        calculateTotal();
    }

    function showPayment() {
        let method = document.querySelector('input[name="payment"]:checked').value;
        document.getElementById("walletBox").style.display = "none";
        document.getElementById("cardBox").style.display = "none";
        document.getElementById("codBox").style.display = "none";

        if (method === "bkash") {
            document.getElementById("walletBox").style.display = "block";
            document.getElementById("walletText").textContent =
                "Send the total to 01700-000000 by bKash, then write your number and Transaction ID.";
        } else if (method === "nagad") {
            document.getElementById("walletBox").style.display = "block";
            document.getElementById("walletText").textContent =
                "Send the total to 01800-000000 by Nagad, then write your number and Transaction ID.";
        } else if (method === "card") {
            document.getElementById("cardBox").style.display = "block";
        } else {
            document.getElementById("codBox").style.display = "block";
        }
        calculateTotal();
    }

    function validateCheckout() {
        let phone = document.getElementById("phone").value.trim();
        let method = document.querySelector('input[name="payment"]:checked').value;
        if (!/^01[0-9]{9}$/.test(phone)) {
            alert("Mobile number must be 11 digits starting with 01.");
            return false;
        }
        if (method === "bkash" || method === "nagad") {
            let wn = document.getElementById("walletNumber").value.trim();
            let trx = document.getElementById("trxId").value.trim();
            if (!/^01[0-9]{9}$/.test(wn)) {
                alert("Enter the 11-digit number you paid from.");
                return false;
            }
            if (trx.length < 8) {
                alert("Enter the Transaction ID (at least 8 characters).");
                return false;
            }
        }
        if (method === "card") {
            let cn = document.getElementById("cardNumber").value.trim();
            let exp = document.getElementById("expiry").value.trim();
            let cvv = document.getElementById("cvv").value.trim();
            if (!/^[0-9]{16}$/.test(cn)) { alert("Card number must be 16 digits."); return false; }
            if (!/^[0-9]{2}\/[0-9]{2}$/.test(exp)) { alert("Expiry must be like 08/28."); return false; }
            if (!/^[0-9]{3}$/.test(cvv)) { alert("CVV must be 3 digits."); return false; }
        }
        if (!document.getElementById("terms").checked) {
            alert("Please agree to the terms.");
            return false;
        }
        return true;
    }

    showPayment();
    </script>
<?php } ?>

<?php require __DIR__ . "/../View/footer.php"; ?>

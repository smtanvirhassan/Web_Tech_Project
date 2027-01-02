<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Product.php";

$cart = $_SESSION["Cart"] ?? [];
if (!is_array($cart)) {
    $cart = [];
}

$productMap = getProductsByIds(array_keys($cart));
$allProductsResult = getProducts("", 0);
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
            "slug" => $prod["slug"],
            "name" => $prod["name"],
            "price" => (float) $prod["price"],
            "stock" => (int) $prod["stock"],
            "quantity" => $qty,
            "line_total" => $lineTotal
        ];
    }
}

$cartMessage = $_SESSION["CartMessage"] ?? "";
$cartError = $_SESSION["CartError"] ?? "";
unset($_SESSION["CartMessage"], $_SESSION["CartError"]);

$pageTitle = "My Cart - KenaKata BD";
$extraCss = [appUrl("Sajid/cart.css")];
$mainClass = "kk-main-full";
require __DIR__ . "/../View/header.php";
?>

<div class="bar" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
    <h1 style="margin:0;">Kenakata BD - Cart</h1>
    <div>
        <a href="<?= e(appUrl("Tanvir/index.php")) ?>">Home</a>
        <a href="<?= e(appUrl("Abir/Products.php")) ?>">Products</a>
        <a href="<?= e(appUrl("Siam/index.php")) ?>">Payment</a>
    </div>
</div>

<div class="container">
    <h2>My Shopping Cart</h2>

    <?php if ($cartMessage !== "") { ?>
        <p class="success"><?= e($cartMessage) ?></p>
    <?php } ?>
    <?php if ($cartError !== "") { ?>
        <p class="error"><?= e($cartError) ?></p>
    <?php } ?>

    <form action="<?= e(appUrl("Controller/cart_action.php")) ?>" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="return_to" value="<?= e(appUrl("Sajid/index.php")) ?>">
        <h3>Quick Add from Store Catalog</h3>
        <table border="1">
            <tr>
                <td><label for="product_id">Product</label></td>
                <td>
                    <select id="product_id" name="product_id" required style="padding:8px;width:280px;">
                        <option value="">Choose a product</option>
                        <?php while ($p = $allProductsResult->fetch_assoc()) {
                            if ((int) $p["stock"] <= 0) continue; ?>
                            <option value="<?= e($p["id"]) ?>">
                                <?= e($p["name"]) ?> — <?= e(number_format((float) $p["price"], 0)) ?> Tk
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label for="quantity">Quantity</label></td>
                <td><input type="number" id="quantity" name="quantity" value="1" min="1" max="20" required></td>
            </tr>
        </table>
        <button type="submit" id="add">Add Product</button>
    </form>

    <table border="1" class="cartTable">
        <tr>
            <th>Product</th>
            <th>Price (Tk)</th>
            <th>Quantity</th>
            <th>Total (Tk)</th>
            <th>Action</th>
        </tr>
        <tbody id="cartitems">
            <?php if (empty($cartItems)) { ?>
                <tr>
                    <td colspan="5">Your cart is empty. <a href="<?= e(appUrl("Abir/Products.php")) ?>">Shop products</a>.</td>
                </tr>
            <?php } else { ?>
                <?php foreach ($cartItems as $item) { ?>
                    <tr>
                        <td>
                            <a href="<?= e(appUrl("Tanvir/product.php?id=" . rawurlencode($item["slug"]))) ?>">
                                <?= e($item["name"]) ?>
                            </a>
                        </td>
                        <td><?= e(number_format($item["price"], 0)) ?></td>
                        <td>
                            <form class="inline" action="<?= e(appUrl("Controller/cart_action.php")) ?>" method="post" style="margin:0;padding:0;">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?= e($item["id"]) ?>">
                                <input type="hidden" name="return_to" value="<?= e(appUrl("Sajid/index.php")) ?>">
                                <input type="number" name="quantity" value="<?= e($item["quantity"]) ?>"
                                    min="1" max="<?= e(max(1, $item["stock"])) ?>" style="width:60px;padding:4px;">
                                <button type="submit" style="margin:0 0 0 4px;padding:5px 8px;">Update</button>
                            </form>
                        </td>
                        <td><?= e(number_format($item["line_total"], 0)) ?></td>
                        <td>
                            <?php if (isset($_SESSION["LoggedInId"])) { ?>
                                <form class="inline" action="<?= e(appUrl("Controller/wishlist_action.php")) ?>" method="post" style="margin:0 4px 0 0;padding:0;">
                                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="action" value="save_from_cart">
                                    <input type="hidden" name="product_id" value="<?= e($item["id"]) ?>">
                                    <button type="submit" style="margin:0;background:#19266e;padding:8px 10px;">Save for Later</button>
                                </form>
                            <?php } ?>
                            <form class="inline" action="<?= e(appUrl("Controller/cart_action.php")) ?>" method="post" style="margin:0;padding:0;">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= e($item["id"]) ?>">
                                <input type="hidden" name="return_to" value="<?= e(appUrl("Sajid/index.php")) ?>">
                                <button type="submit" class="remove" style="margin:0;">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>

    <h3 id="total">Total: <?= e(number_format($subtotal, 0)) ?> Tk</h3>

    <?php if (!empty($cartItems)) { ?>
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <form action="<?= e(appUrl("Controller/cart_action.php")) ?>" method="post"
                onsubmit="return confirm('Clear all items from your cart?')" style="margin:0;padding:0;">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="clear">
                <input type="hidden" name="return_to" value="<?= e(appUrl("Sajid/index.php")) ?>">
                <button type="submit" class="remove">Clear Cart</button>
            </form>
            <a href="<?= e(appUrl("Siam/index.php")) ?>"><button type="button">Proceed to Payment</button></a>
        </div>
    <?php } ?>
</div>

<?php require __DIR__ . "/../View/footer.php"; ?>

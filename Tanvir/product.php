<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Product.php";

$idParam = textInput($_GET, "id");
$product = null;

if ($idParam !== "") {
    if (ctype_digit($idParam)) {
        $product = getProductById((int) $idParam);
    }
    if (!$product) {
        $product = getProductBySlug($idParam);
    }
}

$pageTitle = ($product ? $product["name"] : "Product Not Found") . " - KenaKata BD";
$extraCss = [appUrl("Tanvir/styles.css")];
$mainClass = "kk-main-full";
require __DIR__ . "/../View/header.php";
?>

<div class="product-page">
    <a class="back-link" href="<?= e(appUrl("Abir/Products.php")) ?>">&larr; Back to shop</a>

    <?php if (!$product) { ?>
        <p id="product-message">Product not found.</p>
    <?php } else { ?>
        <div class="product-card" id="product-card">
            <img id="product-image" src="<?= e(productImageUrl($product["image"])) ?>" alt="<?= e($product["name"]) ?>">

            <div class="product-info">
                <p id="product-category"><?= e($product["category_name"]) ?></p>
                <h2 id="product-name"><?= e($product["name"]) ?></h2>
                <p id="product-rating"><?= e($product["rating_text"]) ?></p>
                <p id="product-price">
                    BDT <?= e(number_format((float) $product["price"], 0)) ?>
                    <?php if ($product["old_price"] !== null && (float) $product["old_price"] > (float) $product["price"]) { ?>
                        <del>BDT <?= e(number_format((float) $product["old_price"], 0)) ?></del>
                    <?php } ?>
                </p>
                <p id="product-description"><?= e($product["description"]) ?></p>
                <p><strong>In Stock:</strong> <?= e($product["stock"]) ?></p>

                <?php if ((int) $product["stock"] > 0) { ?>
                    <form action="<?= e(appUrl("Controller/cart_action.php")) ?>" method="post" style="margin-top:12px;">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= e($product["id"]) ?>">
                        <input type="hidden" name="return_to" value="<?= e(appUrl("Sajid/index.php")) ?>">
                        <label for="qty">Quantity:
                            <input type="number" id="qty" name="quantity" value="1" min="1"
                                max="<?= e(min(20, (int) $product["stock"])) ?>" style="width:70px;padding:6px;">
                        </label>
                        <button type="submit">Add to Cart</button>
                    </form>
                <?php } else { ?>
                    <p class="error">Out of stock</p>
                <?php } ?>

                <?php if (isset($_SESSION["LoggedInId"])) { ?>
                    <form action="<?= e(appUrl("Controller/wishlist_action.php")) ?>" method="post" style="margin-top:8px;">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= e($product["id"]) ?>">
                        <button type="submit" style="background:#19266e;">Save to Wishlist</button>
                    </form>
                <?php } ?>

                <ul class="product-perks">
                    <li>Cash on delivery available</li>
                    <li>7-day easy returns</li>
                    <li>Original product with warranty on electronics</li>
                </ul>
            </div>
        </div>
    <?php } ?>
</div>

<?php require __DIR__ . "/../View/footer.php"; ?>

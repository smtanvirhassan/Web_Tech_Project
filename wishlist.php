<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/Wishlist.php";

$wishlistResult = getWishlistByUser((int) $_SESSION["LoggedInId"]);
$wishMessage = $_SESSION["WishlistMessage"] ?? "";
$wishError = $_SESSION["WishlistError"] ?? "";
unset($_SESSION["WishlistMessage"], $_SESSION["WishlistError"]);

$pageTitle = "My Wishlist - KenaKata BD";
require __DIR__ . "/header.php";
?>
<h2>My Wishlist (Saved for Later)</h2>
<?php if ($wishMessage !== "") { ?>
    <p class="success"><?= e($wishMessage) ?></p>
<?php } ?>
<?php if ($wishError !== "") { ?>
    <p class="error"><?= e($wishError) ?></p>
<?php } ?>

<div class="kk-table-wrap">
    <table class="kk-table">
        <tr>
            <th>Image</th><th>Product</th><th>Category</th>
            <th>Price (BDT)</th><th>Stock</th><th>Actions</th>
        </tr>
        <?php
        $hasItems = false;
        while ($row = $wishlistResult->fetch_assoc()) {
            $hasItems = true;
            $imgUrl = productImageUrl($row["image"]);
        ?>
            <tr>
                <td>
                    <?php if ($imgUrl !== "") { ?>
                        <img class="kk-thumb" src="<?= e($imgUrl) ?>" alt="<?= e($row["name"]) ?>">
                    <?php } else { ?>
                        —
                    <?php } ?>
                </td>
                <td>
                    <a href="<?= e(appUrl("Tanvir/product.php?id=" . rawurlencode($row["slug"]))) ?>">
                        <?= e($row["name"]) ?>
                    </a>
                </td>
                <td><?= e($row["category_name"]) ?></td>
                <td><?= e(number_format((float) $row["price"], 2)) ?></td>
                <td><?= e($row["stock"]) ?></td>
                <td>
                    <?php if ((int) $row["stock"] > 0) { ?>
                        <form class="inline" action="<?= e(appUrl("Controller/wishlist_action.php")) ?>" method="post">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="action" value="move_to_cart">
                            <input type="hidden" name="product_id" value="<?= e($row["id"]) ?>">
                            <button type="submit" class="kk-btn kk-btn-small">Move to Cart</button>
                        </form>
                    <?php } ?>
                    <form class="inline" action="<?= e(appUrl("Controller/wishlist_action.php")) ?>" method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="product_id" value="<?= e($row["id"]) ?>">
                        <button type="submit" class="kk-btn kk-btn-danger kk-btn-small">Remove</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        <?php if (!$hasItems) { ?>
            <tr>
                <td colspan="6">
                    Your wishlist is empty.
                    <a href="<?= e(appUrl("Abir/Products.php")) ?>">Browse products</a>
                    or save items from your <a href="<?= e(appUrl("Sajid/index.php")) ?>">cart</a>.
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

<p style="margin-top:16px;">
    <a class="kk-btn" href="<?= e(appUrl("Sajid/index.php")) ?>">Go to Cart</a>
    <a class="kk-btn" href="<?= e(appUrl("Abir/Products.php")) ?>">Continue Shopping</a>
</p>
<?php require __DIR__ . "/footer.php"; ?>

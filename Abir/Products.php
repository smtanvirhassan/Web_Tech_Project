<?php
require_once __DIR__ . "/../auth.php";
require_once __DIR__ . "/../Model/Product.php";

$search = textInput($_GET, "search");
$categoryId = filter_var($_GET["category"] ?? 0, FILTER_VALIDATE_INT);
if (!$categoryId || $categoryId < 0) {
    $categoryId = 0;
}

$categoriesResult = getAllCategories();
$productsResult = getProducts($search, $categoryId);
$cartMessage = $_SESSION["CartMessage"] ?? "";
$cartError = $_SESSION["CartError"] ?? "";
unset($_SESSION["CartMessage"], $_SESSION["CartError"]);

$pageTitle = "Products - KenaKata BD";
$extraCss = [appUrl("Abir/styles.css")];
$mainClass = "kk-main-full";
require __DIR__ . "/../View/header.php";
?>

<div id="main_heading">
    <div id="logo">
        <a href="<?= e(appUrl("Tanvir/index.php")) ?>" style="text-decoration:none;color:#19266e;font-weight:bold;font-size:20px;">
            KenaKata BD
        </a>
    </div>
    <form id="search_bar" action="<?= e(appUrl("Abir/Products.php")) ?>" method="get">
        <?php if ($categoryId > 0) { ?>
            <input type="hidden" name="category" value="<?= e($categoryId) ?>">
        <?php } ?>
        <input type="search" name="search" value="<?= e($search) ?>" placeholder="Search products...">
        <button type="submit">&#128269;</button>
    </form>
    <div id="sign_in">
        <?php if (isset($_SESSION["LoggedInId"])) { ?>
            <a href="<?= e(appUrl("View/dashboard.php")) ?>">
                <span>&#128100;</span>
                <div>
                    <small>Hello,</small>
                    <strong><?= e($_SESSION["LoggedInUsername"]) ?></strong>
                </div>
            </a>
        <?php } else { ?>
            <a href="<?= e(appUrl("View/login.php")) ?>">
                <span>&#128100;</span>
                <div>
                    <small>Hello,</small>
                    <strong>Sign In</strong>
                </div>
            </a>
        <?php } ?>
    </div>
    <div id="cart">
        <a href="<?= e(appUrl("Sajid/index.php")) ?>">
            <span class="cart_icon">&#128722;<span id="cart_count"><?= e(cartCount()) ?></span></span>
            <strong>Cart</strong>
        </a>
    </div>
</div>

<div id="navigation" style="grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));">
    <div>
        <a href="<?= e(appUrl("Abir/Products.php")) ?>"
           style="color:<?= $categoryId === 0 ? "#f2b230" : "#fff" ?>;text-decoration:none;">
           All Products
        </a>
    </div>
    <?php while ($cat = $categoriesResult->fetch_assoc()) { ?>
        <div>
            <a href="<?= e(appUrl("Abir/Products.php?category=" . $cat["id"])) ?>"
               style="color:<?= $categoryId === (int) $cat["id"] ? "#f2b230" : "#fff" ?>;text-decoration:none;">
                <?= e($cat["name"]) ?>
            </a>
        </div>
    <?php } ?>
</div>

<?php if ($cartMessage !== "") { ?>
    <p class="success" style="margin:15px 20px;"><?= e($cartMessage) ?></p>
<?php } ?>
<?php if ($cartError !== "") { ?>
    <p class="error" style="margin:15px 20px;"><?= e($cartError) ?></p>
<?php } ?>

<div id="productsr1" style="grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));">
    <?php
    $found = false;
    while ($row = $productsResult->fetch_assoc()) {
        $found = true;
        $detailUrl = appUrl("Tanvir/product.php?id=" . rawurlencode($row["slug"]));
        $imgUrl = productImageUrl($row["image"]);
    ?>
        <div class="productr1">
            <a href="<?= e($detailUrl) ?>" style="text-decoration:none;color:inherit;">
                <?php if ($imgUrl !== "") { ?>
                    <img src="<?= e($imgUrl) ?>" alt="<?= e($row["name"]) ?>">
                <?php } ?>
                <h4><?= e($row["name"]) ?></h4>
            </a>
            <small style="color:#666;"><?= e($row["category_name"]) ?></small>
            <p>&#2547;<?= e(number_format((float) $row["price"], 0)) ?></p>
            <?php if ((int) $row["stock"] > 0) { ?>
                <form action="<?= e(appUrl("Controller/cart_action.php")) ?>" method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= e($row["id"]) ?>">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="return_to" value="<?= e(appUrl("Abir/Products.php" . ($categoryId > 0 ? "?category=" . $categoryId : ""))) ?>">
                    <button type="submit">Add to Cart</button>
                </form>
            <?php } else { ?>
                <button type="button" disabled style="opacity:0.6;cursor:not-allowed;">Out of Stock</button>
            <?php } ?>
        </div>
    <?php } ?>
    <?php if (!$found) { ?>
        <p style="grid-column:1 / -1;background:#fff;padding:20px;border-radius:5px;">
            No products matched your filter.
            <a href="<?= e(appUrl("Abir/Products.php")) ?>">View all products</a>.
        </p>
    <?php } ?>
</div>

<?php require __DIR__ . "/../View/footer.php"; ?>

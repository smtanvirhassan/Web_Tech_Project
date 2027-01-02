<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
require_once __DIR__ . "/../Model/Product.php";

$categoriesResult = getAllCategories();
$id = isset($id) ? (int) $id : filter_var($_GET["id"] ?? 0, FILTER_VALIDATE_INT);
$isEdit = ($id && $id > 0);
$errors = $errors ?? [];

if ($isEdit && !isset($name)) {
    $existing = getProductById($id);
    if (!$existing) {
        die("Product not found.");
    }
    $slug = $existing["slug"];
    $name = $existing["name"];
    $categoryId = (int) $existing["category_id"];
    $price = (string) $existing["price"];
    $oldPrice = $existing["old_price"] !== null ? (string) $existing["old_price"] : "";
    $ratingText = $existing["rating_text"];
    $description = $existing["description"];
    $currentImage = $existing["image"];
    $imageUrl = preg_match("#^https?://#i", $currentImage) ? $currentImage : "";
    $stock = (string) $existing["stock"];
    $isBestseller = (int) $existing["is_bestseller"];
} else {
    $slug = $slug ?? "";
    $name = $name ?? "";
    $categoryId = isset($categoryId) ? (int) $categoryId : 0;
    $price = $price ?? "";
    $oldPrice = $oldPrice ?? "";
    $ratingText = $ratingText ?? "★ 4.8 (new)";
    $description = $description ?? "";
    $currentImage = $currentImage ?? "";
    $imageUrl = $imageUrl ?? "";
    $stock = $stock ?? "20";
    $isBestseller = isset($isBestseller) ? (int) $isBestseller : 0;
}

$pageTitle = ($isEdit ? "Edit Product" : "Add Product") . " - KenaKata BD";
require __DIR__ . "/header.php";
?>
<h2><?= $isEdit ? "Edit Product" : "Add New Product" ?></h2>
<?php if (!empty($errors["Form"])) { ?>
    <p class="error"><?= e($errors["Form"]) ?></p>
<?php } ?>

<form class="kk-form" action="<?= e(appUrl("Controller/product_save.php")) ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= e($isEdit ? $id : 0) ?>">
    <input type="hidden" name="CurrentImage" value="<?= e($currentImage) ?>">

    <label>Product Name *
        <input type="text" name="Name" maxlength="120" value="<?= e($name) ?>" required>
    </label>
    <span class="error"><?= e($errors["Name"] ?? "") ?></span>

    <label>URL Slug * (lowercase letters, numbers, hyphens — e.g. bluetooth-speaker)
        <input type="text" name="Slug" maxlength="60" value="<?= e($slug) ?>" required>
    </label>
    <span class="error"><?= e($errors["Slug"] ?? "") ?></span>

    <label>Category *
        <select name="CategoryId" required>
            <option value="">Select category</option>
            <?php while ($cat = $categoriesResult->fetch_assoc()) { ?>
                <option value="<?= e($cat["id"]) ?>" <?php if ((int) $cat["id"] === $categoryId) echo "selected"; ?>>
                    <?= e($cat["name"]) ?>
                </option>
            <?php } ?>
        </select>
    </label>
    <span class="error"><?= e($errors["CategoryId"] ?? "") ?></span>

    <label>Price (BDT) *
        <input type="number" step="0.01" min="1" name="Price" value="<?= e($price) ?>" required>
    </label>
    <span class="error"><?= e($errors["Price"] ?? "") ?></span>

    <label>Old Price (BDT, optional)
        <input type="number" step="0.01" min="0" name="OldPrice" value="<?= e($oldPrice) ?>">
    </label>
    <span class="error"><?= e($errors["OldPrice"] ?? "") ?></span>

    <label>Stock Quantity *
        <input type="number" min="0" name="Stock" value="<?= e($stock) ?>" required>
    </label>
    <span class="error"><?= e($errors["Stock"] ?? "") ?></span>

    <label>Rating Text (optional)
        <input type="text" name="RatingText" maxlength="60" value="<?= e($ratingText) ?>">
    </label>

    <label>Description *
        <textarea name="Description" rows="4" maxlength="2000" required><?= e($description) ?></textarea>
    </label>
    <span class="error"><?= e($errors["Description"] ?? "") ?></span>

    <label>Upload Product Image (optional, JPG/PNG, max 2 MB)
        <input type="file" name="ProductImage" accept="image/jpeg,image/png">
    </label>
    <span class="error"><?= e($errors["ProductImage"] ?? "") ?></span>

    <label>OR Image URL (optional, starts with https://)
        <input type="text" name="ImageUrl" maxlength="255" value="<?= e($imageUrl) ?>" placeholder="https://...">
    </label>
    <span class="error"><?= e($errors["ImageUrl"] ?? "") ?></span>

    <?php if ($currentImage !== "") { ?>
        <p>Current image: <img class="kk-thumb" src="<?= e(productImageUrl($currentImage)) ?>" alt="Current"></p>
    <?php } ?>

    <label class="inline">
        <input type="checkbox" name="IsBestseller" value="1" <?php if ($isBestseller === 1) echo "checked"; ?>>
        Show in Best Sellers on Home Page
    </label>
    <br>

    <button type="submit" class="kk-btn"><?= $isEdit ? "Update Product" : "Create Product" ?></button>
    <a class="kk-btn" href="<?= e(appUrl("View/dashboard.php")) ?>">Cancel</a>
</form>
<?php require __DIR__ . "/footer.php"; ?>

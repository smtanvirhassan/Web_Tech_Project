<?php
require_once __DIR__ . "/../auth.php";
requireAdmin();
postOnly();
require_once __DIR__ . "/../Model/Product.php";

$id = filter_var($_POST["id"] ?? 0, FILTER_VALIDATE_INT);
$isEdit = ($id && $id > 0);
if ($isEdit && !getProductById($id)) {
    die("Product not found.");
}

$name = textInput($_POST, "Name");
$slug = strtolower(textInput($_POST, "Slug"));
$categoryId = filter_var($_POST["CategoryId"] ?? 0, FILTER_VALIDATE_INT);
$priceRaw = textInput($_POST, "Price");
$oldPriceRaw = textInput($_POST, "OldPrice");
$stockRaw = textInput($_POST, "Stock");
$ratingText = textInput($_POST, "RatingText");
$description = textInput($_POST, "Description");
$imageUrl = textInput($_POST, "ImageUrl");
$currentImage = textInput($_POST, "CurrentImage");
$isBestseller = isset($_POST["IsBestseller"]) ? 1 : 0;

$errors = [];
$price = filter_var($priceRaw, FILTER_VALIDATE_FLOAT);
$oldPrice = null;
$stock = filter_var($stockRaw, FILTER_VALIDATE_INT);

if ($name === "" || strlen($name) > 120) {
    $errors["Name"] = "Enter a product name (max 120 chars).";
}
if (!preg_match("/^[a-z0-9-]{2,60}$/", $slug)) {
    $errors["Slug"] = "Use 2-60 lowercase letters, numbers or hyphens.";
} elseif (productSlugExists($slug, $isEdit ? $id : 0)) {
    $errors["Slug"] = "That slug is already in use.";
}
if (!$categoryId || $categoryId <= 0 || !categoryExists($categoryId)) {
    $errors["CategoryId"] = "Select a valid category.";
}
if ($price === false || $price <= 0) {
    $errors["Price"] = "Enter a price greater than 0.";
}
if ($oldPriceRaw !== "") {
    $tmpOld = filter_var($oldPriceRaw, FILTER_VALIDATE_FLOAT);
    if ($tmpOld === false || $tmpOld < 0) {
        $errors["OldPrice"] = "Enter a valid old price.";
    } else {
        $oldPrice = $tmpOld;
    }
}
if ($stock === false || $stock < 0) {
    $errors["Stock"] = "Enter a valid stock quantity (0 or more).";
}
if ($description === "" || strlen($description) > 2000) {
    $errors["Description"] = "Enter a description (max 2000 chars).";
}
if ($imageUrl !== "" && (strlen($imageUrl) > 255 ||
    !filter_var($imageUrl, FILTER_VALIDATE_URL) ||
    !preg_match("#^https?://#i", $imageUrl))) {
    $errors["ImageUrl"] = "Enter a valid http/https image URL.";
}
if ($ratingText === "") {
    $ratingText = "★ 4.8 (new)";
}

$finalImage = $imageUrl !== "" ? $imageUrl : $currentImage;
$uploadedName = "";
$destination = "";
$file = $_FILES["ProductImage"] ?? null;

if ($file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($file["error"] !== UPLOAD_ERR_OK ||
        !is_string($file["tmp_name"]) || !is_uploaded_file($file["tmp_name"])) {
        $errors["ProductImage"] = "Upload failed.";
    } elseif ($file["size"] > 2 * 1024 * 1024) {
        $errors["ProductImage"] = "Maximum image size is 2 MB.";
    } else {
        $mime = mime_content_type($file["tmp_name"]);
        if ($mime === "image/jpeg") {
            $ext = ".jpg";
        } elseif ($mime === "image/png") {
            $ext = ".png";
        } else {
            $errors["ProductImage"] = "Only JPG or PNG images are allowed.";
            $ext = "";
        }
        if (empty($errors) && $ext !== "") {
            $uploadedName = bin2hex(random_bytes(16)) . $ext;
            $destination = __DIR__ . "/../uploads/" . $uploadedName;
            if (!move_uploaded_file($file["tmp_name"], $destination)) {
                $errors["ProductImage"] = "Could not save image.";
                $uploadedName = "";
            } else {
                $finalImage = $uploadedName;
            }
        }
    }
}

if (empty($errors)) {
    if ($isEdit) {
        $ok = updateProduct($id, $slug, $name, $categoryId, $price, $oldPrice,
            $ratingText, $description, $finalImage, $stock, $isBestseller);
        $msg = "Product updated.";
    } else {
        $ok = createProduct($slug, $name, $categoryId, $price, $oldPrice,
            $ratingText, $description, $finalImage, $stock, $isBestseller);
        $msg = "Product added.";
    }

    if ($ok) {
        $_SESSION["DashboardMessage"] = $msg;
        header("Location: " . appUrl("View/dashboard.php"));
        exit;
    }
    if ($uploadedName !== "" && $destination !== "" && is_file($destination)) {
        unlink($destination);
    }
    $errors["Form"] = "Could not save product. Check the slug and fields.";
}

$price = $priceRaw;
$oldPrice = $oldPriceRaw;
$stock = $stockRaw;
require __DIR__ . "/../View/product_form.php";

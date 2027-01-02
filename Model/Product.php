<?php
require_once __DIR__ . "/Database.php";

function dbFail($msg = "Database operation failed.") {
    http_response_code(500);
    die($msg);
}

function getAllCategories() {
    global $conn;
    $result = $conn->query("SELECT id, name, image_url FROM categories ORDER BY id");
    if (!$result) { dbFail(); }
    return $result;
}

function getProducts($search = "", $categoryId = 0) {
    global $conn;
    $sql = "SELECT p.id, p.slug, p.name, p.category_id, c.name AS category_name,
                   p.price, p.old_price, p.rating_text, p.description,
                   p.image, p.stock, p.is_bestseller
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE 1 = 1";
    $types = "";
    $params = [];

    if ($categoryId > 0) {
        $sql .= " AND p.category_id = ?";
        $types .= "i";
        $params[] = $categoryId;
    }
    if ($search !== "") {
        $sql .= " AND (p.name LIKE ? OR c.name LIKE ? OR p.description LIKE ?)";
        $pattern = "%" . $search . "%";
        $types .= "sss";
        $params[] = $pattern;
        $params[] = $pattern;
        $params[] = $pattern;
    }
    $sql .= " ORDER BY p.id";

    if ($types === "") {
        $result = $conn->query($sql);
        if (!$result) { dbFail(); }
        return $result;
    }

    $stmt = $conn->prepare($sql);
    if (!$stmt) { dbFail(); }
    $stmt->bind_param($types, ...$params);
    if (!$stmt->execute()) {
        $stmt->close();
        dbFail();
    }
    $result = $stmt->get_result();
    $stmt->close();
    if (!$result) { dbFail(); }
    return $result;
}

function getBestsellers($limit = 6) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT p.id, p.slug, p.name, p.category_id, c.name AS category_name,
                p.price, p.old_price, p.rating_text, p.description, p.image, p.stock
         FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE p.is_bestseller = 1
         ORDER BY p.id
         LIMIT ?"
    );
    if (!$stmt) { dbFail(); }
    $stmt->bind_param("i", $limit);
    if (!$stmt->execute()) {
        $stmt->close();
        dbFail();
    }
    $result = $stmt->get_result();
    $stmt->close();
    if (!$result) { dbFail(); }
    return $result;
}

function getProductById($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT p.id, p.slug, p.name, p.category_id, c.name AS category_name,
                p.price, p.old_price, p.rating_text, p.description,
                p.image, p.stock, p.is_bestseller
         FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE p.id = ?"
    );
    if (!$stmt) { dbFail(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) {
        $stmt->close();
        dbFail();
    }
    $result = $stmt->get_result();
    $product = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $product;
}

function getProductBySlug($slug) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT p.id, p.slug, p.name, p.category_id, c.name AS category_name,
                p.price, p.old_price, p.rating_text, p.description,
                p.image, p.stock, p.is_bestseller
         FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE p.slug = ?"
    );
    if (!$stmt) { dbFail(); }
    $stmt->bind_param("s", $slug);
    if (!$stmt->execute()) {
        $stmt->close();
        dbFail();
    }
    $result = $stmt->get_result();
    $product = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $product;
}

function getProductsByIds($ids) {
    global $conn;
    $cleanIds = [];
    foreach ($ids as $id) {
        $n = (int) $id;
        if ($n > 0) {
            $cleanIds[] = $n;
        }
    }
    $cleanIds = array_values(array_unique($cleanIds));
    if (empty($cleanIds)) {
        return [];
    }

    $placeholders = implode(",", array_fill(0, count($cleanIds), "?"));
    $types = str_repeat("i", count($cleanIds));
    $stmt = $conn->prepare(
        "SELECT p.id, p.slug, p.name, c.name AS category_name, p.price, p.image, p.stock
         FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE p.id IN ($placeholders)"
    );
    if (!$stmt) { dbFail(); }
    $stmt->bind_param($types, ...$cleanIds);
    if (!$stmt->execute()) {
        $stmt->close();
        dbFail();
    }
    $result = $stmt->get_result();
    $map = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $map[(int) $row["id"]] = $row;
        }
    }
    $stmt->close();
    return $map;
}

function createProduct($slug, $name, $categoryId, $price, $oldPrice, $ratingText,
                       $description, $image, $stock, $isBestseller) {
    global $conn;
    $stmt = $conn->prepare(
        "INSERT INTO products
         (slug, name, category_id, price, old_price, rating_text, description, image, stock, is_bestseller)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param(
        "ssiddsssii",
        $slug, $name, $categoryId, $price, $oldPrice,
        $ratingText, $description, $image, $stock, $isBestseller
    );
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function updateProduct($id, $slug, $name, $categoryId, $price, $oldPrice, $ratingText,
                       $description, $image, $stock, $isBestseller) {
    global $conn;
    $stmt = $conn->prepare(
        "UPDATE products
         SET slug = ?, name = ?, category_id = ?, price = ?, old_price = ?,
             rating_text = ?, description = ?, image = ?, stock = ?, is_bestseller = ?
         WHERE id = ?"
    );
    if (!$stmt) { return false; }
    $stmt->bind_param(
        "ssiddsssiii",
        $slug, $name, $categoryId, $price, $oldPrice,
        $ratingText, $description, $image, $stock, $isBestseller, $id
    );
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function deleteProduct($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    if (!$stmt) { return false; }
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function productSlugExists($slug, $excludeId = 0) {
    global $conn;
    if ($excludeId > 0) {
        $stmt = $conn->prepare("SELECT id FROM products WHERE slug = ? AND id <> ?");
        if (!$stmt) { return true; }
        $stmt->bind_param("si", $slug, $excludeId);
    } else {
        $stmt = $conn->prepare("SELECT id FROM products WHERE slug = ?");
        if (!$stmt) { return true; }
        $stmt->bind_param("s", $slug);
    }
    if (!$stmt->execute()) {
        $stmt->close();
        return true;
    }
    $result = $stmt->get_result();
    $exists = $result ? ($result->num_rows > 0) : true;
    $stmt->close();
    return $exists;
}

function categoryExists($categoryId) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM categories WHERE id = ?");
    if (!$stmt) { return false; }
    $stmt->bind_param("i", $categoryId);
    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }
    $result = $stmt->get_result();
    $exists = $result ? ($result->num_rows > 0) : false;
    $stmt->close();
    return $exists;
}

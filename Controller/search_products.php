<?php
require_once __DIR__ . "/../auth.php";
header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store");
require_once __DIR__ . "/../Model/Product.php";

$search = textInput($_GET, "search");
$items = [];
if ($search !== "") {
    $result = getProducts($search, 0);
    while ($row = $result->fetch_assoc()) {
        $items[] = [
            "id" => (int) $row["id"],
            "slug" => $row["slug"],
            "name" => $row["name"],
            "category" => $row["category_name"],
            "price" => (float) $row["price"],
            "image" => productImageUrl($row["image"])
        ];
    }
}
echo json_encode($items);

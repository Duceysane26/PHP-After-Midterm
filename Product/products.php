<?php
header("Content-Type: application/json");
require_once "connection.php";

$action = $_POST["action"] ?? "";

function response($status, $message, $data = null)
{
    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ]);
    exit();
}

if ($action === "create") {
    $name = trim($_POST["product_name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $price = $_POST["price"] ?? "";
    $quantity = $_POST["quantity"] ?? "";
    $description = trim($_POST["description"] ?? "");

    if ($name === "" || $category === "" || $price === "" || $quantity === "") {
        response(false, "Please fill in all required fields.");
    }
    if (!is_numeric($price) || (float) $price < 0) {
        response(false, "Please enter a valid price.");
    }
    if (filter_var($quantity, FILTER_VALIDATE_INT) === false || (int) $quantity < 0) {
        response(false, "Please enter a valid quantity.");
    }

    $stmt = $conn->prepare("INSERT INTO products (product_name, category, price, quantity, description) VALUES (?, ?, ?, ?, ?)");
    $priceValue = (float) $price;
    $quantityValue = (int) $quantity;
    $stmt->bind_param("ssdis", $name, $category, $priceValue, $quantityValue, $description);
    if ($stmt->execute()) {
        response(true, "Product registered successfully.");
    }
    response(false, "Unable to register product.");
}

if ($action === "readAll") {
    $result = $conn->query("SELECT product_id, product_name, category, price, quantity, description, date_registered FROM products ORDER BY product_id ASC");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    response(true, "Products loaded successfully.", $data);
}

if ($action === "read") {
    $id = (int) ($_POST["product_id"] ?? 0);
    $stmt = $conn->prepare("SELECT product_id, product_name, category, price, quantity, description, date_registered FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        response(true, "Product found.", $row);
    }
    response(false, "Product not found.");
}

if ($action === "update") {
    $id = (int) ($_POST["product_id"] ?? 0);
    $name = trim($_POST["product_name"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $price = $_POST["price"] ?? "";
    $quantity = $_POST["quantity"] ?? "";
    $description = trim($_POST["description"] ?? "");

    if ($id < 1 || $name === "" || $category === "" || $price === "" || $quantity === "") {
        response(false, "Please fill in all required fields.");
    }
    if (!is_numeric($price) || (float) $price < 0) {
        response(false, "Please enter a valid price.");
    }
    if (filter_var($quantity, FILTER_VALIDATE_INT) === false || (int) $quantity < 0) {
        response(false, "Please enter a valid quantity.");
    }

    $priceValue = (float) $price;
    $quantityValue = (int) $quantity;
    $stmt = $conn->prepare("UPDATE products SET product_name = ?, category = ?, price = ?, quantity = ?, description = ? WHERE product_id = ?");
    $stmt->bind_param("ssdisi", $name, $category, $priceValue, $quantityValue, $description, $id);
    if ($stmt->execute() && $stmt->affected_rows >= 0) {
        response(true, "Product updated successfully.");
    }
    response(false, "Unable to update product.");
}

if ($action === "delete") {
    $id = (int) ($_POST["product_id"] ?? 0);
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        response(true, "Product deleted successfully.");
    }
    response(false, "Product not found or already deleted.");
}

response(false, "Invalid action.");
?>
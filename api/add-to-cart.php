<?php
require_once '../config/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$productId = (int)$data['product_id'];
$quantity = (int)$data['quantity'];
$color = isset($data['color']) ? sanitize($data['color']) : '';

$conn = getDBConnection();

// Check if product exists
$product = getSingleRow("SELECT id, stock FROM products WHERE id = ? AND status = 'active'", [$productId]);

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    $conn->close();
    exit;
}

// Check if item already in cart
$existing = getSingleRow(
    "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND color = ?",
    [$_SESSION['user_id'], $productId, $color]
);

if ($existing) {
    $newQuantity = $existing['quantity'] + $quantity;
    if ($newQuantity > $product['stock']) {
        echo json_encode(['success' => false, 'message' => 'Not enough stock']);
        $conn->close();
        exit;
    }
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $newQuantity, $existing['id']);
    $stmt->execute();
    $stmt->close();
} else {
    if ($quantity > $product['stock']) {
        echo json_encode(['success' => false, 'message' => 'Not enough stock']);
        $conn->close();
        exit;
    }
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, color, quantity) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $_SESSION['user_id'], $productId, $color, $quantity);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
echo json_encode(['success' => true, 'message' => 'Product added to cart']);
?>


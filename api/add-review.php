<?php
require_once '../config/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$productId = (int)$data['product_id'];
$rating = (int)$data['rating'];
$comment = sanitize($data['comment']);

if ($rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Invalid rating']);
    exit;
}

$conn = getDBConnection();

// Check if user already reviewed this product
$existing = getSingleRow(
    "SELECT id FROM reviews WHERE user_id = ? AND product_id = ?",
    [$_SESSION['user_id'], $productId]
);

if ($existing) {
    echo json_encode(['success' => false, 'message' => 'You have already reviewed this product']);
    $conn->close();
    exit;
}

$stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $productId, $_SESSION['user_id'], $rating, $comment);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Review submitted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit review']);
}

$stmt->close();
$conn->close();
?>


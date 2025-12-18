<?php
require_once 'config/config.php';
requireLogin();

if (!isset($_GET['order'])) {
    header('Location: index.php');
    exit;
}

$orderNumber = sanitize($_GET['order']);
$conn = getDBConnection();

$order = getSingleRow("SELECT * FROM orders WHERE order_number = ? AND user_id = ?", [$orderNumber, $_SESSION['user_id']]);

if (!$order) {
    header('Location: index.php');
    exit;
}

$orderItems = getMultipleRows("SELECT * FROM order_items WHERE order_id = ?", [$order['id']]);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="order-success-section">
        <div class="container">
            <div class="success-content">
                <div class="success-icon">✓</div>
                <h1>Order Placed Successfully!</h1>
                <p>Thank you for your purchase. Your order number is: <strong><?php echo $order['order_number']; ?></strong></p>
                
                <div class="order-details">
                    <h2>Order Details</h2>
                    <div class="detail-row">
                        <span>Order Number:</span>
                        <span><?php echo $order['order_number']; ?></span>
                    </div>
                    <div class="detail-row">
                        <span>Order Date:</span>
                        <span><?php echo date('F d, Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="detail-row">
                        <span>Status:</span>
                        <span class="status-badge <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span>Total:</span>
                        <span><strong><?php echo formatPrice($order['total_price']); ?></strong></span>
                    </div>
                </div>

                <div class="order-items">
                    <h3>Items Ordered</h3>
                    <?php foreach ($orderItems as $item): ?>
                    <div class="order-item">
                        <span><?php echo $item['product_name']; ?></span>
                        <span><?php echo $item['quantity']; ?> x <?php echo formatPrice($item['price']); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="success-actions">
                    <a href="orders.php" class="btn btn-primary">View My Orders</a>
                    <a href="products.php" class="btn btn-outline">Continue Shopping</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


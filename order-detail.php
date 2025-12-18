<?php
require_once 'config/config.php';
requireLogin();

if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit;
}

$orderId = (int)$_GET['id'];
$conn = getDBConnection();

$order = getSingleRow("SELECT * FROM orders WHERE id = ? AND user_id = ?", [$orderId, $_SESSION['user_id']]);

if (!$order) {
    header('Location: orders.php');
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
    <title>Order Detail - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="order-detail-section">
        <div class="container">
            <h1>Order Details</h1>
            
            <div class="order-detail-content">
                <div class="order-info-card">
                    <h2>Order Information</h2>
                    <div class="info-row">
                        <span>Order Number:</span>
                        <span><?php echo $order['order_number']; ?></span>
                    </div>
                    <div class="info-row">
                        <span>Order Date:</span>
                        <span><?php echo date('F d, Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="info-row">
                        <span>Status:</span>
                        <span class="status-badge <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                </div>

                <div class="shipping-info-card">
                    <h2>Shipping Information</h2>
                    <p><strong>Address:</strong><br><?php echo nl2br($order['shipping_address']); ?></p>
                    <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                    <?php if ($order['notes']): ?>
                        <p><strong>Notes:</strong> <?php echo $order['notes']; ?></p>
                    <?php endif; ?>
                </div>

                <div class="order-items-card">
                    <h2>Order Items</h2>
                    <div class="order-items-list">
                        <?php foreach ($orderItems as $item): ?>
                        <div class="order-detail-item">
                            <div>
                                <h4><?php echo $item['product_name']; ?></h4>
                                <?php if ($item['color']): ?>
                                    <p>Color: <?php echo $item['color']; ?></p>
                                <?php endif; ?>
                                <p>Quantity: <?php echo $item['quantity']; ?></p>
                            </div>
                            <div class="item-price">
                                <?php echo formatPrice($item['price'] * $item['quantity']); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="order-summary-card">
                    <h2>Order Summary</h2>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($order['total_price'] - $order['shipping_cost'] - $order['delivery_fee'] + $order['discount']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span><?php echo formatPrice($order['shipping_cost']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span><?php echo formatPrice($order['delivery_fee']); ?></span>
                    </div>
                    <?php if ($order['discount'] > 0): ?>
                    <div class="summary-row">
                        <span>Discount</span>
                        <span>-<?php echo formatPrice($order['discount']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="summary-divider"></div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span><?php echo formatPrice($order['total_price']); ?></span>
                    </div>
                </div>
            </div>

            <div class="order-actions">
                <a href="orders.php" class="btn btn-outline">Back to Orders</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


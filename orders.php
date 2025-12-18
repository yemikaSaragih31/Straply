<?php
require_once 'config/config.php';
requireLogin();

$conn = getDBConnection();

$orders = getMultipleRows(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
    [$_SESSION['user_id']]
);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="orders-section">
        <div class="container">
            <h1>My Orders</h1>
            
            <?php if (empty($orders)): ?>
                <div class="empty-orders">
                    <p>You have no orders yet.</p>
                    <a href="products.php" class="btn btn-primary">Start Shopping</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <h3>Order #<?php echo $order['order_number']; ?></h3>
                                <p>Placed on <?php echo date('F d, Y', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div class="order-status">
                                <span class="status-badge <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                                <span class="order-total"><?php echo formatPrice($order['total_price']); ?></span>
                            </div>
                        </div>
                        <div class="order-body">
                            <?php
                            $conn = getDBConnection();
                            $items = getMultipleRows("SELECT * FROM order_items WHERE order_id = ?", [$order['id']]);
                            $conn->close();
                            ?>
                            <p><strong><?php echo count($items); ?></strong> item(s)</p>
                            <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-outline">View Details</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


<?php
require_once '../config/config.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit;
}

$orderId = (int)$_GET['id'];
$conn = getDBConnection();

$order = getSingleRow(
    "SELECT o.*, u.name as user_name, u.email as user_email 
     FROM orders o 
     JOIN users u ON o.user_id = u.id 
     WHERE o.id = ?",
    [$orderId]
);

if (!$order) {
    header('Location: orders.php');
    exit;
}

$orderItems = getMultipleRows("SELECT * FROM order_items WHERE order_id = ?", [$order['id']]);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status = sanitize($_POST['status']);
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();
    $stmt->close();
    header('Location: order-detail.php?id=' . $orderId);
    exit;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Detail - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <h1>Order Detail</h1>
            <a href="orders.php" class="btn btn-outline">Back to Orders</a>

            <div class="admin-section">
                <h2>Order Information</h2>
                <div class="info-grid">
                    <div>
                        <strong>Order Number:</strong> <?php echo $order['order_number']; ?>
                    </div>
                    <div>
                        <strong>Order Date:</strong> <?php echo date('F d, Y H:i', strtotime($order['created_at'])); ?>
                    </div>
                    <div>
                        <strong>Customer:</strong> <?php echo $order['user_name']; ?>
                    </div>
                    <div>
                        <strong>Email:</strong> <?php echo $order['user_email']; ?>
                    </div>
                    <div>
                        <strong>Status:</strong>
                        <form method="POST" style="display: inline-block;">
                            <select name="status" onchange="this.form.submit()">
                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </div>
                </div>
            </div>

            <div class="admin-section">
                <h2>Shipping Information</h2>
                <p><strong>Address:</strong><br><?php echo nl2br($order['shipping_address']); ?></p>
                <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                <?php if ($order['notes']): ?>
                    <p><strong>Notes:</strong> <?php echo $order['notes']; ?></p>
                <?php endif; ?>
            </div>

            <div class="admin-section">
                <h2>Order Items</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Color</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td><?php echo $item['product_name']; ?></td>
                            <td><?php echo $item['color'] ?: 'N/A'; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo formatPrice($item['price']); ?></td>
                            <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="admin-section">
                <h2>Order Summary</h2>
                <div class="summary-box">
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span><?php echo formatPrice($order['total_price'] - $order['shipping_cost'] - $order['delivery_fee'] + $order['discount']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span><?php echo formatPrice($order['shipping_cost']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee:</span>
                        <span><?php echo formatPrice($order['delivery_fee']); ?></span>
                    </div>
                    <?php if ($order['discount'] > 0): ?>
                    <div class="summary-row">
                        <span>Discount:</span>
                        <span>-<?php echo formatPrice($order['discount']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span><?php echo formatPrice($order['total_price']); ?></span>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>


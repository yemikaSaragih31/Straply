<?php
require_once 'config/config.php';
requireLogin();

$conn = getDBConnection();

// Get user info
$user = getSingleRow("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);

// Get cart items
$cartItems = getMultipleRows(
    "SELECT c.*, p.name, p.price, p.image, p.stock 
     FROM cart c 
     JOIN products p ON c.product_id = p.id 
     WHERE c.user_id = ?",
    [$_SESSION['user_id']]
);

if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

// Calculate totals
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 15000;
$deliveryFee = 10000;
$discount = 0;
$total = $subtotal + $shipping + $deliveryFee - $discount;

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $shippingAddress = sanitize($_POST['shipping_address']);
    $phone = sanitize($_POST['phone']);
    $notes = sanitize($_POST['notes']);
    
    // Create order
    $orderNumber = generateOrderNumber();
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_number, total_price, shipping_cost, delivery_fee, discount, shipping_address, phone, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isddddsss", $_SESSION['user_id'], $orderNumber, $total, $shipping, $deliveryFee, $discount, $shippingAddress, $phone, $notes);
    
    if ($stmt->execute()) {
        $orderId = $conn->insert_id;
        
        // Add order items
        $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, color, quantity) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($cartItems as $item) {
            $itemStmt->bind_param("iisdsi", $orderId, $item['product_id'], $item['name'], $item['price'], $item['color'], $item['quantity']);
            $itemStmt->execute();
        }
        $itemStmt->close();
        
        // Clear cart
        $conn->query("DELETE FROM cart WHERE user_id = " . $_SESSION['user_id']);
        
        $stmt->close();
        $conn->close();
        
        header('Location: order-success.php?order=' . $orderNumber);
        exit;
    } else {
        $error_message = "Error creating order. Please try again.";
    }
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="checkout-section">
        <div class="container">
            <h1>Checkout</h1>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form method="POST" class="checkout-form">
                <div class="checkout-content">
                    <div class="checkout-left">
                        <h2>Shipping Information</h2>
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required readonly>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required readonly>
                        </div>
                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Shipping Address *</label>
                            <textarea name="shipping_address" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Notes (Optional)</label>
                            <textarea name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="checkout-right">
                        <h2>Order Summary</h2>
                        <?php foreach ($cartItems as $item): ?>
                        <div class="checkout-item">
                            <img src="<?php echo getProductImage($item['image']); ?>" alt="<?php echo $item['name']; ?>">
                            <div>
                                <h4><?php echo $item['name']; ?></h4>
                                <?php if ($item['color']): ?>
                                    <p>Color: <?php echo $item['color']; ?></p>
                                <?php endif; ?>
                                <p>Qty: <?php echo $item['quantity']; ?> x <?php echo formatPrice($item['price']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="checkout-summary">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span><?php echo formatPrice($shipping); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Delivery Fee</span>
                                <span><?php echo formatPrice($deliveryFee); ?></span>
                            </div>
                            <?php if ($discount > 0): ?>
                            <div class="summary-row">
                                <span>Discount</span>
                                <span>-<?php echo formatPrice($discount); ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="summary-divider"></div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span><?php echo formatPrice($total); ?></span>
                            </div>
                        </div>
                        
                        <button type="submit" name="place_order" class="btn btn-primary btn-large">Place Order</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


<?php
require_once 'config/config.php';
requireLogin();

$conn = getDBConnection();

// Handle quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $cartId = (int)$_POST['cart_id'];
        $quantity = (int)$_POST['quantity'];
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("iii", $quantity, $cartId, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['remove_item'])) {
        $cartId = (int)$_POST['cart_id'];
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $cartId, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
    }
}

// Get cart items
$cartItems = getMultipleRows(
    "SELECT c.*, p.name, p.price, p.image, p.stock 
     FROM cart c 
     JOIN products p ON c.product_id = p.id 
     WHERE c.user_id = ?",
    [$_SESSION['user_id']]
);

// Calculate totals
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 15000;
$deliveryFee = 10000;
$total = $subtotal + $shipping + $deliveryFee;

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="cart-section">
        <div class="container">
            <h1>YOUR CART</h1>
            <div class="cart-content">
                <div class="cart-items">
                    <?php if (empty($cartItems)): ?>
                        <div class="empty-cart">
                            <p>Your cart is empty</p>
                            <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item">
                            <img src="<?php echo getProductImage($item['image']); ?>" alt="<?php echo $item['name']; ?>">
                            <div class="cart-item-info">
                                <h3><?php echo $item['name']; ?></h3>
                                <?php if ($item['color']): ?>
                                    <p>Color: <?php echo $item['color']; ?></p>
                                <?php endif; ?>
                                <p class="item-price"><?php echo formatPrice($item['price']); ?></p>
                            </div>
                            <form method="POST" class="quantity-form" id="form_<?php echo $item['id']; ?>">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <button type="button" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">-</button>
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" id="qty_<?php echo $item['id']; ?>">
                                <button type="button" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                            </form>
                            <form method="POST" class="remove-form">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="remove_item" class="remove-btn">×</button>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?php echo formatPrice($subtotal); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping <a href="#" onclick="return false;">CHANGE</a></span>
                        <span><?php echo formatPrice($shipping); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span><?php echo formatPrice($deliveryFee); ?></span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span><?php echo formatPrice($total); ?></span>
                    </div>
                    <div class="coupon-section">
                        <input type="text" placeholder="Enter coupon code" id="couponCode">
                        <button onclick="applyCoupon()" class="btn btn-outline">APPLY</button>
                    </div>
                    <?php if (!empty($cartItems)): ?>
                        <a href="checkout.php" class="btn btn-primary btn-large">CHECKOUT</a>
                        <a href="products.php" class="btn btn-outline btn-large">CONTINUE SHOPPING</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <?php include 'includes/newsletter.php'; ?>

    <?php include 'includes/footer.php'; ?>

    <script>
    function updateQuantity(cartId, delta) {
        const input = document.getElementById('qty_' + cartId);
        const form = document.getElementById('form_' + cartId);
        let value = parseInt(input.value) + delta;
        
        // If quantity would be 0 or less, remove the item instead
        if (value < 1) {
            // Find the remove form - it's the next sibling of the quantity form
            const cartItem = form.closest('.cart-item');
            const removeForm = cartItem.querySelector('.remove-form');
            if (removeForm) {
                removeForm.submit();
            }
            return;
        }
        
        if (value > parseInt(input.max)) value = parseInt(input.max);
        
        input.value = value;
        
        // Add hidden input for update_quantity
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'update_quantity';
        hiddenInput.value = '1';
        form.appendChild(hiddenInput);
        
        // Submit form
        form.submit();
    }
    function applyCoupon() {
        const code = document.getElementById('couponCode').value;
        alert('Coupon feature coming soon!');
    }
    </script>
</body>
</html>


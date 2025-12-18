<?php
require_once 'config/config.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$productId = (int)$_GET['id'];
$conn = getDBConnection();

// Get product
$product = getSingleRow("SELECT * FROM products WHERE id = ? AND status = 'active'", [$productId]);

if (!$product) {
    header('Location: products.php');
    exit;
}

// Get product images
$productImages = getMultipleRows("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order", [$productId]);
if (empty($productImages)) {
    $productImages = [['image_url' => getProductImage($product['image'])]];
}

// Get product colors
$productColors = getMultipleRows("SELECT * FROM product_colors WHERE product_id = ?", [$productId]);

// Get reviews
$reviews = getMultipleRows(
    "SELECT r.*, u.name as user_name 
     FROM reviews r 
     LEFT JOIN users u ON r.user_id = u.id 
     WHERE r.product_id = ? AND r.status = 'approved' 
     ORDER BY r.created_at DESC",
    [$productId]
);

// Calculate average rating
$avgRating = getSingleRow(
    "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
     FROM reviews 
     WHERE product_id = ? AND status = 'approved'",
    [$productId]
);

// Get related products
$relatedProducts = getMultipleRows(
    "SELECT * FROM products 
     WHERE category_id = ? AND id != ? AND status = 'active' 
     LIMIT 4",
    [$product['category_id'], $productId]
);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Product Detail -->
    <section class="product-detail-section">
        <div class="container">
            <div class="product-detail-content">
                <div class="product-images">
                    <div class="main-image">
                        <img id="mainImage" src="<?php echo $productImages[0]['image_url']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="thumbnail-images">
                        <?php foreach ($productImages as $img): ?>
                            <img src="<?php echo $img['image_url']; ?>" alt="" onclick="changeMainImage(this.src)">
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="product-info">
                    <h1><?php echo $product['name']; ?></h1>
                    <div class="product-price-section">
                        <?php if ($product['original_price'] && $product['original_price'] > $product['price']): 
                            $discount = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
                        ?>
                            <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                            <span class="original-price"><?php echo formatPrice($product['original_price']); ?></span>
                            <span class="discount-badge">-<?php echo $discount; ?>%</span>
                        <?php else: ?>
                            <span class="current-price"><?php echo formatPrice($product['price']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="product-rating">
                        <?php 
                        $rating = $avgRating['avg_rating'] ? round($avgRating['avg_rating']) : 0;
                        for ($i = 1; $i <= 5; $i++): 
                        ?>
                            <span class="<?php echo $i <= $rating ? 'filled' : ''; ?>">★</span>
                        <?php endfor; ?>
                        <span class="rating-text">(<?php echo $avgRating['total_reviews'] ?: 0; ?> reviews)</span>
                    </div>
                    
                    <?php if (!empty($productColors)): ?>
                    <div class="color-selector">
                        <label>Color:</label>
                        <div class="color-options">
                            <?php foreach ($productColors as $index => $color): ?>
                                <div class="color-option <?php echo $index === 0 ? 'selected' : ''; ?>" 
                                     data-color="<?php echo $color['color_name']; ?>"
                                     style="background-color: <?php echo $color['color_code']; ?>"
                                     onclick="selectColor(this, '<?php echo $color['color_name']; ?>')"></div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="selectedColor" value="<?php echo $productColors[0]['color_name']; ?>">
                    </div>
                    <?php endif; ?>

                    <div class="quantity-selector">
                        <button onclick="changeQuantity(-1)">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                        <button onclick="changeQuantity(1)">+</button>
                    </div>

                    <button class="btn btn-primary btn-large" onclick="addToCart()">Tambahkan ke Keranjang</button>
                </div>
            </div>

            <!-- Tabs -->
            <div class="product-tabs">
                <button class="tab-btn active" onclick="showTab('details')">Product Details</button>
                <button class="tab-btn" onclick="showTab('reviews')">Rating & Reviews</button>
                <button class="tab-btn" onclick="showTab('faq')">FAQs</button>
            </div>

            <div id="tabDetails" class="tab-content active">
                <h3>Product Details</h3>
                <p><?php echo nl2br($product['description']); ?></p>
            </div>

            <div id="tabReviews" class="tab-content">
                <div class="reviews-header">
                    <h3>All Reviews (<?php echo $avgRating['total_reviews'] ?: 0; ?>)</h3>
                    <div class="reviews-actions">
                        <select id="reviewSort">
                            <option value="latest">Latest</option>
                            <option value="oldest">Oldest</option>
                            <option value="highest">Highest Rating</option>
                            <option value="lowest">Lowest Rating</option>
                        </select>
                        <?php if (isLoggedIn()): ?>
                            <button class="btn btn-primary" onclick="openReviewForm()">Write a Review</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="reviews-grid">
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="review-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?php echo $i <= $review['rating'] ? 'filled' : ''; ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        <p class="review-text"><?php echo nl2br($review['comment']); ?></p>
                        <div class="review-author">
                            <strong><?php echo $review['user_name']; ?></strong>
                            <span class="verified">✓ Verified Purchase</span>
                        </div>
                        <p class="review-date">Posted on <?php echo date('F d, Y', strtotime($review['created_at'])); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="tabFaq" class="tab-content">
                <h3>Frequently Asked Questions</h3>
                <div class="faq-list">
                    <div class="faq-item">
                        <h4>Bagaimana cara perawatan strap HP?</h4>
                        <p>Strap HP STRAPLY dapat dibersihkan dengan kain lembab. Hindari kontak dengan bahan kimia keras.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Apakah produk ini garansi?</h4>
                        <p>Ya, semua produk kami memiliki garansi selama 2 tahun untuk kerusakan pada saat produksi.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Berapa lama pengiriman?</h4>
                        <p>Pengiriman memakan waktu 2-5 hari kerja untuk wilayah Indonesia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <section class="related-products">
        <div class="container">
            <h2>YOU MIGHT ALSO LIKE</h2>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $related): ?>
                <div class="product-card">
                    <a href="product-detail.php?id=<?php echo $related['id']; ?>">
                        <img src="<?php echo getProductImage($related['image']); ?>" alt="<?php echo $related['name']; ?>">
                    </a>
                    <div class="product-info">
                        <h3><a href="product-detail.php?id=<?php echo $related['id']; ?>"><?php echo $related['name']; ?></a></h3>
                        <div class="product-rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="filled">★</span>
                            <?php endfor; ?>
                        </div>
                        <p class="product-price"><?php echo formatPrice($related['price']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Newsletter -->
    <?php include 'includes/newsletter.php'; ?>

    <?php include 'includes/footer.php'; ?>

    <script>
    function changeMainImage(src) {
        document.getElementById('mainImage').src = src;
    }
    function selectColor(element, color) {
        document.querySelectorAll('.color-option').forEach(el => el.classList.remove('selected'));
        element.classList.add('selected');
        document.getElementById('selectedColor').value = color;
    }
    function changeQuantity(delta) {
        const input = document.getElementById('quantity');
        let value = parseInt(input.value) + delta;
        const max = parseInt(input.max);
        if (value < 1) value = 1;
        if (value > max) value = max;
        input.value = value;
    }
    function addToCart() {
        <?php if (!isLoggedIn()): ?>
            alert('Please login to add items to cart');
            window.location.href = 'login.php';
        <?php else: ?>
            const productId = <?php echo $product['id']; ?>;
            const quantity = document.getElementById('quantity').value;
            const color = document.getElementById('selectedColor') ? document.getElementById('selectedColor').value : '';
            
            fetch('api/add-to-cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({product_id: productId, quantity: quantity, color: color})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Product added to cart!');
                    window.location.reload();
                } else {
                    alert(data.message || 'Error adding to cart');
                }
            });
        <?php endif; ?>
    }
    function showTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById('tab' + tab.charAt(0).toUpperCase() + tab.slice(1)).classList.add('active');
        event.target.classList.add('active');
    }
    function openReviewForm() {
        const rating = prompt('Enter your rating (1-5):');
        if (rating && rating >= 1 && rating <= 5) {
            const comment = prompt('Enter your review:');
            if (comment) {
                fetch('api/add-review.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        product_id: <?php echo $productId; ?>,
                        rating: rating,
                        comment: comment
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Review submitted! It will be reviewed before publishing.');
                        location.reload();
                    } else {
                        alert(data.message || 'Error submitting review');
                    }
                });
            }
        }
    }
    </script>
</body>
</html>


<?php
require_once 'config/config.php';
$conn = getDBConnection();

// Get featured products
$featuredProducts = getMultipleRows(
    "SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT 6"
);

// Get testimonials
$testimonials = getMultipleRows(
    "SELECT * FROM testimonials WHERE status = 'active' ORDER BY created_at DESC LIMIT 3"
);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STRAPLY - Cute Look, Safe Grip</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Cute Look, Safe Grip<br>Amanin HP-mu,<br>Tambahin <span class="highlight">Gayamu</span></h1>
                    <p>Koleksi strap HP terbaru dengan desain yang cute dan elegan. Jaga smartphone-mu dengan style yang unik!</p>
                    <a href="products.php" class="btn btn-primary">SHOP NOW</a>
                </div>
                <div class="hero-image">
                    <img src="assets/images/rose-white.jpg" alt="STRAPLY Phone Strap">
                </div>
            </div>
        </div>
    </section>

    <!-- Special Offers Banner -->
    <section class="special-offers">
        <div class="container">
            <div class="offers-banner">
                <h2>GET SPECIAL OFFERS!</h2>
                <p>Dapatkan diskon hingga 40% untuk pembelian pertama Anda</p>
                <a href="products.php" class="btn btn-primary">SHOP NOW</a>
            </div>
        </div>
    </section>

    <!-- Our Collections -->
    <section class="collections">
        <div class="container">
            <div class="section-header">
                <span class="decorative-line"></span>
                <h2>OUR COLLECTIONS</h2>
                <span class="decorative-line"></span>
            </div>
            <div class="collections-grid">
                <?php foreach ($featuredProducts as $index => $product): ?>
                <div class="collection-item">
                    <div class="collection-number"><?php echo $index + 1; ?></div>
                    <img src="<?php echo getProductImage($product['image']); ?>" alt="<?php echo $product['name']; ?>">
                    <p><?php echo $product['short_description'] ?: $product['name']; ?></p>
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">SHOP NOW</a>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center" style="margin-top: 40px;">
                <a href="products.php" class="btn btn-outline">Jelajahi Koleksi</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <span class="decorative-line"></span>
                <h2>TESTIMONIALS</h2>
                <span class="decorative-line"></span>
            </div>
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card" onclick="openTestimonial(<?php echo $testimonial['id']; ?>)">
                    <div class="stars">
                        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                            <span>★</span>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-text"><?php echo substr($testimonial['comment'], 0, 100) . '...'; ?></p>
                    <div class="testimonial-author">
                        <strong><?php echo $testimonial['name']; ?></strong>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonial Modal -->
    <div id="testimonialModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="testimonialContent"></div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
    function openTestimonial(id) {
        fetch('api/get-testimonial.php?id=' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('testimonialContent').innerHTML = `
                    <h3>${data.name}</h3>
                    <div class="stars">${'★'.repeat(data.rating)}</div>
                    <p>${data.comment}</p>
                `;
                document.getElementById('testimonialModal').style.display = 'block';
            });
    }
    document.querySelector('.close').onclick = function() {
        document.getElementById('testimonialModal').style.display = 'none';
    }
    </script>
</body>
</html>


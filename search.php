<?php
require_once 'config/config.php';

$query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$results = [];

if (!empty($query)) {
    $conn = getDBConnection();
    $results = getMultipleRows(
        "SELECT * FROM products WHERE (name LIKE ? OR description LIKE ?) AND status = 'active' LIMIT 20",
        ["%$query%", "%$query%"]
    );
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="search-section">
        <div class="container">
            <h1>Search Products</h1>
            <form method="GET" class="search-form">
                <input type="text" name="q" placeholder="Search for products..." value="<?php echo htmlspecialchars($query); ?>" required>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>

            <?php if (!empty($query)): ?>
                <h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>
                <?php if (empty($results)): ?>
                    <p>No products found.</p>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($results as $product): ?>
                        <div class="product-card">
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                <img src="<?php echo getProductImage($product['image']); ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                            <div class="product-info">
                                <h3><a href="product-detail.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></h3>
                                <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


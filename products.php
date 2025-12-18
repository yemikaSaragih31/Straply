<?php
require_once 'config/config.php';
$conn = getDBConnection();

// Get filter parameters
$category = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
$show = isset($_GET['show']) ? $_GET['show'] : 16;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $show;

// Build query
$where = "WHERE status = 'active'";
$params = [];

if (!empty($search)) {
    $where .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if (!empty($category)) {
    $where .= " AND category_id = ?";
    $params[] = $category;
}

// Count total products
$countQuery = "SELECT COUNT(*) as total FROM products $where";
$totalResult = getSingleRow($countQuery, $params);
$totalProducts = $totalResult['total'];

// Build sort
$orderBy = "ORDER BY created_at DESC";
switch ($sort) {
    case 'price_low':
        $orderBy = "ORDER BY price ASC";
        break;
    case 'price_high':
        $orderBy = "ORDER BY price DESC";
        break;
    case 'name':
        $orderBy = "ORDER BY name ASC";
        break;
}

// Get products
$query = "SELECT * FROM products $where $orderBy LIMIT ? OFFSET ?";
$params[] = $show;
$params[] = $offset;

// Convert params to string types for bind_param
$types = '';
foreach ($params as $param) {
    if (is_int($param)) {
        $types .= 'i';
    } else {
        $types .= 's';
    }
}

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get categories
$categories = getMultipleRows("SELECT * FROM categories ORDER BY name");

$conn->close();
$totalPages = ceil($totalProducts / $show);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Banner -->
    <section class="page-banner">
        <div class="container">
            <h1>Shop</h1>
        </div>
    </section>

    <!-- Filter Bar -->
    <section class="filter-bar">
        <div class="container">
            <div class="filter-content">
                <div class="filter-actions">
                    <select name="show" id="showSelect">
                        <option value="16" <?php echo $show == 16 ? 'selected' : ''; ?>>Show 16</option>
                        <option value="32" <?php echo $show == 32 ? 'selected' : ''; ?>>Show 32</option>
                        <option value="48" <?php echo $show == 48 ? 'selected' : ''; ?>>Show 48</option>
                    </select>
                    <select name="sort" id="sortSelect">
                        <option value="default" <?php echo $sort == 'default' ? 'selected' : ''; ?>>Default Sorting</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="products-section">
        <div class="container">
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <?php if ($product['original_price'] && $product['original_price'] > $product['price']): ?>
                        <span class="new-badge">New</span>
                    <?php endif; ?>
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo getProductImage($product['image']); ?>" alt="<?php echo $product['name']; ?>">
                    </a>
                    <div class="product-info">
                        <h3><a href="product-detail.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></h3>
                        <p class="product-variant"><?php echo $product['short_description'] ?: 'Phone Strap'; ?></p>
                        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                        <p class="product-brand">by Straply</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&show=<?php echo $show; ?>&sort=<?php echo $sort; ?>&category=<?php echo $category; ?>&search=<?php echo urlencode($search); ?>" class="pagination-btn">Previous</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= min($totalPages, 5); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&show=<?php echo $show; ?>&sort=<?php echo $sort; ?>&category=<?php echo $category; ?>&search=<?php echo urlencode($search); ?>" 
                       class="pagination-btn <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&show=<?php echo $show; ?>&sort=<?php echo $sort; ?>&category=<?php echo $category; ?>&search=<?php echo urlencode($search); ?>" class="pagination-btn">Next</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <?php include 'includes/features.php'; ?>

    <?php include 'includes/footer.php'; ?>

    <script>
    document.getElementById('showSelect').addEventListener('change', function() {
        updateFilters();
    });
    document.getElementById('sortSelect').addEventListener('change', function() {
        updateFilters();
    });
    function updateFilters() {
        const show = document.getElementById('showSelect').value;
        const sort = document.getElementById('sortSelect').value;
        const url = new URL(window.location);
        url.searchParams.set('show', show);
        url.searchParams.set('sort', sort);
        url.searchParams.set('page', '1');
        window.location = url.toString();
    }
    </script>

</body>
</html>


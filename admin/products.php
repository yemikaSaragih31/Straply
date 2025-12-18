<?php
require_once '../config/config.php';
requireAdmin();

// Helper function untuk admin area
function getAdminProductImage($imagePath) {
    $img = getProductImage($imagePath);
    // Jika path tidak dimulai dengan ../ atau assets/, tambahkan ../
    if (strpos($img, '../') === false && strpos($img, 'http') === false) {
        return '../' . $img;
    }
    return $img;
}

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE id = $id");
    header('Location: products.php');
    exit;
}

$products = getMultipleRows(
    "SELECT p.*, c.name as category_name 
     FROM products p 
     LEFT JOIN categories c ON p.category_id = c.id 
     ORDER BY p.created_at DESC"
);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="admin-header-section">
                <h1>Products</h1>
                <a href="product-form.php" class="btn btn-primary">Add New Product</a>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><img src="<?php echo getAdminProductImage($product['image']); ?>" alt="" class="table-image"></td>
                        <td><?php echo $product['name']; ?></td>
                        <td><?php echo $product['category_name'] ?: 'N/A'; ?></td>
                        <td><?php echo formatPrice($product['price']); ?></td>
                        <td><?php echo $product['stock']; ?></td>
                        <td><span class="status-badge <?php echo $product['status']; ?>"><?php echo ucfirst($product['status']); ?></span></td>
                        <td>
                            <a href="product-form.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>


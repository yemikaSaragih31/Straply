<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();
$product = null;
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId) {
    $product = getSingleRow("SELECT * FROM products WHERE id = ?", [$productId]);
}

$categories = getMultipleRows("SELECT * FROM categories ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $slug = strtolower(str_replace(' ', '-', $name));
    $description = sanitize($_POST['description']);
    $shortDescription = sanitize($_POST['short_description']);
    $price = (float)$_POST['price'];
    $originalPrice = !empty($_POST['original_price']) ? (float)$_POST['original_price'] : null;
    $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $stock = (int)$_POST['stock'];
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = sanitize($_POST['status']);
    $image = $product['image'] ?? 'assets/images/placeholder.jpg';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = '../uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fileName = time() . '_' . uniqid() . '.' . $extension;
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image = 'uploads/products/' . $fileName;
        }
    }

    if ($productId) {
        // Update
        $stmt = $conn->prepare("UPDATE products SET name = ?, slug = ?, description = ?, short_description = ?, price = ?, original_price = ?, category_id = ?, stock = ?, featured = ?, status = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssssddsiissi", $name, $slug, $description, $shortDescription, $price, $originalPrice, $categoryId, $stock, $featured, $status, $image, $productId);
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO products (name, slug, description, short_description, price, original_price, category_id, stock, featured, status, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssddsiiss", $name, $slug, $description, $shortDescription, $price, $originalPrice, $categoryId, $stock, $featured, $status, $image);
    }

    if ($stmt->execute()) {
        $newProductId = $productId ?: $conn->insert_id;
        $stmt->close();
        $conn->close();
        header('Location: products.php');
        exit;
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
    <title><?php echo $productId ? 'Edit' : 'Add'; ?> Product - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <h1><?php echo $productId ? 'Edit' : 'Add'; ?> Product</h1>

            <form method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Price *</label>
                        <input type="number" name="price" step="0.01" value="<?php echo $product['price'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Original Price (for discount)</label>
                        <input type="number" name="original_price" step="0.01" value="<?php echo $product['original_price'] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($product['category_id']) && $product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo $cat['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Stock *</label>
                        <input type="number" name="stock" value="<?php echo $product['stock'] ?? 0; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Short Description</label>
                    <input type="text" name="short_description" value="<?php echo htmlspecialchars($product['short_description'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" rows="5" required><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Product Image</label>
                    <?php if (isset($product['image']) && $product['image']): ?>
                        <img src="../<?php echo $product['image']; ?>" alt="" style="max-width: 200px; display: block; margin-bottom: 10px;">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="active" <?php echo (!isset($product['status']) || $product['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (isset($product['status']) && $product['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="featured" value="1" <?php echo (isset($product['featured']) && $product['featured']) ? 'checked' : ''; ?>>
                            Featured Product
                        </label>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo $productId ? 'Update' : 'Create'; ?> Product</button>
                    <a href="products.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>


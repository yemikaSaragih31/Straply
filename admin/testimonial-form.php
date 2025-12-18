<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();
$testimonial = null;
$testimonialId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($testimonialId) {
    $testimonial = getSingleRow("SELECT * FROM testimonials WHERE id = ?", [$testimonialId]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $rating = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment']);
    $status = sanitize($_POST['status']);

    if ($testimonialId) {
        $stmt = $conn->prepare("UPDATE testimonials SET name = ?, rating = ?, comment = ?, status = ? WHERE id = ?");
        $stmt->bind_param("sissi", $name, $rating, $comment, $status, $testimonialId);
    } else {
        $stmt = $conn->prepare("INSERT INTO testimonials (name, rating, comment, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $name, $rating, $comment, $status);
    }

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header('Location: testimonials.php');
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
    <title><?php echo $testimonialId ? 'Edit' : 'Add'; ?> Testimonial - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <h1><?php echo $testimonialId ? 'Edit' : 'Add'; ?> Testimonial</h1>

            <form method="POST" class="admin-form">
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($testimonial['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Rating *</label>
                    <select name="rating" required>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo (isset($testimonial['rating']) && $testimonial['rating'] == $i) ? 'selected' : ''; ?>>
                                <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Comment *</label>
                    <textarea name="comment" rows="5" required><?php echo htmlspecialchars($testimonial['comment'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" <?php echo (!isset($testimonial['status']) || $testimonial['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($testimonial['status']) && $testimonial['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?php echo $testimonialId ? 'Update' : 'Create'; ?> Testimonial</button>
                    <a href="testimonials.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>


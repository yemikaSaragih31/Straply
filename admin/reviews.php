<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Handle status update
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $conn->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: reviews.php');
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $conn->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: reviews.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM reviews WHERE id = $id");
    header('Location: reviews.php');
    exit;
}

$reviews = getMultipleRows(
    "SELECT r.*, u.name as user_name, p.name as product_name 
     FROM reviews r 
     JOIN users u ON r.user_id = u.id 
     JOIN products p ON r.product_id = p.id 
     ORDER BY r.created_at DESC"
);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <h1>Product Reviews</h1>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?php echo $review['id']; ?></td>
                        <td><?php echo $review['product_name']; ?></td>
                        <td><?php echo $review['user_name']; ?></td>
                        <td><?php echo str_repeat('★', $review['rating']); ?></td>
                        <td><?php echo substr($review['comment'], 0, 50) . '...'; ?></td>
                        <td><span class="status-badge <?php echo $review['status']; ?>"><?php echo ucfirst($review['status']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($review['created_at'])); ?></td>
                        <td>
                            <?php if ($review['status'] == 'pending'): ?>
                                <a href="?approve=<?php echo $review['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                                <a href="?reject=<?php echo $review['id']; ?>" class="btn btn-sm btn-warning">Reject</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $review['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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


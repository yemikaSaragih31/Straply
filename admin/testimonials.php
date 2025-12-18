<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM testimonials WHERE id = $id");
    header('Location: testimonials.php');
    exit;
}

// Handle status toggle
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $current = getSingleRow("SELECT status FROM testimonials WHERE id = ?", [$id]);
    $newStatus = $current['status'] == 'active' ? 'inactive' : 'active';
    $stmt = $conn->prepare("UPDATE testimonials SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $id);
    $stmt->execute();
    $stmt->close();
    header('Location: testimonials.php');
    exit;
}

$testimonials = getMultipleRows("SELECT * FROM testimonials ORDER BY created_at DESC");

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="admin-header-section">
                <h1>Testimonials</h1>
                <a href="testimonial-form.php" class="btn btn-primary">Add New</a>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $testimonial): ?>
                    <tr>
                        <td><?php echo $testimonial['id']; ?></td>
                        <td><?php echo $testimonial['name']; ?></td>
                        <td><?php echo str_repeat('★', $testimonial['rating']); ?></td>
                        <td><?php echo substr($testimonial['comment'], 0, 50) . '...'; ?></td>
                        <td>
                            <a href="?toggle=<?php echo $testimonial['id']; ?>">
                                <span class="status-badge <?php echo $testimonial['status']; ?>"><?php echo ucfirst($testimonial['status']); ?></span>
                            </a>
                        </td>
                        <td>
                            <a href="testimonial-form.php?id=<?php echo $testimonial['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="?delete=<?php echo $testimonial['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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


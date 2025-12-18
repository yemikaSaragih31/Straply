<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Handle status update
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: messages.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM contact_messages WHERE id = $id");
    header('Location: messages.php');
    exit;
}

$messages = getMultipleRows("SELECT * FROM contact_messages ORDER BY created_at DESC");

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <h1>Contact Messages</h1>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                    <tr class="<?php echo $message['status'] == 'unread' ? 'unread' : ''; ?>">
                        <td><?php echo $message['id']; ?></td>
                        <td><?php echo $message['name']; ?></td>
                        <td><?php echo $message['email']; ?></td>
                        <td><?php echo $message['subject'] ?: 'N/A'; ?></td>
                        <td><?php echo substr($message['message'], 0, 50) . '...'; ?></td>
                        <td><span class="status-badge <?php echo $message['status']; ?>"><?php echo ucfirst($message['status']); ?></span></td>
                        <td><?php echo date('M d, Y', strtotime($message['created_at'])); ?></td>
                        <td>
                            <a href="message-detail.php?id=<?php echo $message['id']; ?>" class="btn btn-sm">View</a>
                            <?php if ($message['status'] == 'unread'): ?>
                                <a href="?read=<?php echo $message['id']; ?>" class="btn btn-sm btn-primary">Mark Read</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $message['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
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


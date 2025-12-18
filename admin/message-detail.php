<?php
require_once '../config/config.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: messages.php');
    exit;
}

$messageId = (int)$_GET['id'];
$conn = getDBConnection();

// Mark as read
$stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
$stmt->bind_param("i", $messageId);
$stmt->execute();
$stmt->close();

$message = getSingleRow("SELECT * FROM contact_messages WHERE id = ?", [$messageId]);

if (!$message) {
    header('Location: messages.php');
    exit;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Detail - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <h1>Message Detail</h1>
            <a href="messages.php" class="btn btn-outline">Back to Messages</a>

            <div class="admin-section">
                <div class="info-grid">
                    <div>
                        <strong>From:</strong> <?php echo $message['name']; ?>
                    </div>
                    <div>
                        <strong>Email:</strong> <a href="mailto:<?php echo $message['email']; ?>"><?php echo $message['email']; ?></a>
                    </div>
                    <div>
                        <strong>Subject:</strong> <?php echo $message['subject'] ?: 'N/A'; ?>
                    </div>
                    <div>
                        <strong>Date:</strong> <?php echo date('F d, Y H:i', strtotime($message['created_at'])); ?>
                    </div>
                    <div>
                        <strong>Status:</strong> <span class="status-badge <?php echo $message['status']; ?>"><?php echo ucfirst($message['status']); ?></span>
                    </div>
                </div>
            </div>

            <div class="admin-section">
                <h2>Message</h2>
                <div class="message-content">
                    <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>


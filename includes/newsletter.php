<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
    $email = sanitize($_POST['email']);
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    $subscribed = true;
}
?>
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <h2>STAY UPTO DATE ABOUT OUR LATEST OFFERS</h2>
            <form method="POST" class="newsletter-form">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" name="subscribe" class="btn btn-primary">Subscribe to Newsletter</button>
            </form>
            <?php if (isset($subscribed)): ?>
                <p class="newsletter-success">Thank you for subscribing!</p>
            <?php endif; ?>
        </div>
    </div>
</section>


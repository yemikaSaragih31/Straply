<?php
require_once 'config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    
    if ($stmt->execute()) {
        $success_message = "Terima kasih! Pesan Anda telah terkirim.";
    } else {
        $error_message = "Maaf, terjadi kesalahan. Silakan coba lagi.";
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - STRAPLY</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- About Hero -->
    <section class="about-hero">
        <div class="container">
            <h1 class="about-title">About</h1>
            <div class="about-content">
                <div class="about-text">
                    <h2>We are more than a shop, this is a lifestyle.</h2>
                    <p>Renowned as one of the best suppliers of phone straps with elegant and cute styles. Welcome to Straply.</p>
                    <a href="products.php" class="btn btn-primary">Shop Now</a>
                </div>
                <div class="about-images">
                    <img src="assets/images/pink-kawaii.jpg" alt="Straply Product 1">
                    <img src="assets/images/white-delicate.jpg" alt="Straply Product 2">
                    <img src="assets/images/pink-bow.jpg" alt="Straply Product 3">
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <?php include 'includes/features.php'; ?>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <h2 class="section-title">The story so far.</h2>
            <div class="story-content">
                <div class="story-item">
                    <div class="story-number">25</div>
                    <h3>How it started</h3>
                    <p>Dimulai dari passion untuk aksesoris phone yang unik dan stylish, kami memutuskan untuk memulai menjual aksesoris phone handmade ini. Dengan dedikasi tinggi terhadap kualitas dan desain, kami berkomitmen untuk memberikan produk terbaik kepada pelanggan.</p>
                </div>
                <div class="story-item">
                    <h3>The web store is live</h3>
                    <p>Sekarang, lebih dari 100 phone strap handmade tersedia secara online. Kami terus berinovasi dan menambah koleksi untuk memenuhi kebutuhan fashion dan gaya hidup modern Anda. Setiap produk dibuat dengan cinta dan perhatian terhadap detail.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch With Us</h2>
            <p class="section-subtitle">Hubungi kami untuk pertanyaan, saran, atau kerjasama</p>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <span class="contact-icon">📍</span>
                        <div>
                            <strong>Address</strong>
                            <p>Jl. Raya Kuta No. 100, Kuta, Medan, Sumatera Utara</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">📞</span>
                        <div>
                            <strong>Phone</strong>
                            <p>+62 812 3456 7890</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon">🕒</span>
                        <div>
                            <strong>Working Time</strong>
                            <p>Monday - Friday: 9 AM - 5 PM<br>Saturday - Sunday: 10 AM - 4 PM</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-error"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Full Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email Address" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="subject" placeholder="Subject" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Message" rows="5" required></textarea>
                        </div>
                        <button type="submit" name="submit_contact" class="btn btn-primary">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>


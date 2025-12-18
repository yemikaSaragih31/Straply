<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <a href="index.php">STRAPLY</a>
            </div>
            <nav class="nav-menu">
                <a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">HOME</a>
                <a href="products.php" class="<?php echo $current_page == 'products.php' ? 'active' : ''; ?>">SHOP</a>
                <a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">ABOUT</a>
            </nav>
            <div class="header-icons">
                <a href="search.php" class="icon-btn"><span>🔍</span></a>
                <a href="cart.php" class="icon-btn">
                    <span>🛒</span>
                    <?php if (isLoggedIn()): 
                        $conn = getDBConnection();
                        $cartCount = getSingleRow("SELECT COUNT(*) as count FROM cart WHERE user_id = ?", [$_SESSION['user_id']])['count'];
                        $conn->close();
                        if ($cartCount > 0): ?>
                            <span class="badge"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </a>
                <?php if (isLoggedIn()): ?>
                    <a href="profile.php" class="icon-btn"><span>👤</span></a>
                    <a href="logout.php" class="icon-btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="icon-btn"><span>👤</span></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>


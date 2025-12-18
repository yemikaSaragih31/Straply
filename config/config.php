<?php
session_start();

// Site Configuration
define('SITE_NAME', 'STRAPLY');
define('SITE_URL', 'http://localhost/straply');
define('BASE_PATH', __DIR__ . '/../');

// Path Configuration
define('UPLOAD_PATH', BASE_PATH . 'uploads/');
define('PRODUCT_IMAGE_PATH', BASE_PATH . 'uploads/products/');

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }
}

function formatPrice($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

function generateOrderNumber() {
    return 'ORD' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getProductImage($imagePath, $fallback = 'assets/images/placeholder.jpg') {
    if (empty($imagePath)) {
        return $fallback;
    }
    
    // Normalize path - pastikan path relatif dari root
    $normalizedPath = $imagePath;
    
    // Cek apakah path sudah relatif dari root
    if (strpos($imagePath, 'assets/') === 0 || strpos($imagePath, 'uploads/') === 0) {
        $normalizedPath = $imagePath;
    } elseif (strpos($imagePath, '/') === 0) {
        // Absolute path, hilangkan leading slash
        $normalizedPath = substr($imagePath, 1);
    } else {
        // Path relatif, tambahkan assets/images/ jika belum ada
        if (strpos($imagePath, 'assets/images/') === false) {
            $normalizedPath = 'assets/images/' . $imagePath;
        } else {
            $normalizedPath = $imagePath;
        }
    }
    
    // Cek apakah file gambar ada (relative dari BASE_PATH)
    $fullPath = BASE_PATH . $normalizedPath;
    if (file_exists($fullPath)) {
        return $normalizedPath;
    }
    
    // Jika tidak ada, coba gunakan fallback gambar yang ada
    $fallbackImages = [
        'assets/images/blue-white.jpg',
        'assets/images/hero-strap.jpg',
        'assets/images/pink-bow.jpg',
        'assets/images/pink-white.jpg',
        'assets/images/pink-initial.jpg',
        'assets/images/white-classic.jpg',
        'assets/images/white-delicate.jpg'
    ];
    
    foreach ($fallbackImages as $fallbackImg) {
        $fullFallbackPath = BASE_PATH . $fallbackImg;
        if (file_exists($fullFallbackPath)) {
            return $fallbackImg;
        }
    }
    
    return $fallback;
}

// Include database connection
require_once __DIR__ . '/database.php';


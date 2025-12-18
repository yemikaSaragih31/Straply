<?php
/**
 * Script untuk setup gambar produk
 * Jalankan sekali setelah database setup
 */

require_once 'config/config.php';

$conn = getDBConnection();

// Daftar produk dengan path gambar yang sesuai
$products = [
    [
        'name' => 'Strap HP Aesthetic Rose White',
        'image' => 'assets/images/rose-white.jpg',
        'alt_image' => 'assets/images/1.png' // fallback
    ],
    [
        'name' => 'Strap HP Aesthetic Pink Bow',
        'image' => 'assets/images/pink-bow.jpg',
        'alt_image' => 'assets/images/home.jpg'
    ],
    [
        'name' => 'Strap HP Aesthetic Pink Kawaii',
        'image' => 'assets/images/pink-kawaii.jpg',
        'alt_image' => 'assets/images/dua.jpg'
    ],
    [
        'name' => 'Strap HP Aesthetic Black White',
        'image' => 'assets/images/black-white.jpg',
        'alt_image' => 'assets/images/tiga.jpeg'
    ],
    [
        'name' => 'Strap HP Aesthetic White Classic',
        'image' => 'assets/images/white-classic.jpg',
        'alt_image' => 'assets/images/1.png'
    ],
    [
        'name' => 'Strap HP Aesthetic White Delicate',
        'image' => 'assets/images/white-delicate.jpg',
        'alt_image' => 'assets/images/home.jpg'
    ],
    [
        'name' => 'Strap HP Aesthetic Blue White',
        'image' => 'assets/images/blue-white.jpg',
        'alt_image' => 'assets/images/dua.jpg'
    ],
    [
        'name' => 'Strap HP Aesthetic Pink Initial',
        'image' => 'assets/images/pink-initial.jpg',
        'alt_image' => 'assets/images/tiga.jpeg'
    ]
];

echo "Updating product images...\n";

foreach ($products as $product) {
    // Cek apakah file gambar utama ada, jika tidak gunakan alternatif
    $imagePath = $product['image'];
    if (!file_exists($imagePath) && isset($product['alt_image'])) {
        $imagePath = $product['alt_image'];
    }
    
    $stmt = $conn->prepare("UPDATE products SET image = ? WHERE name = ?");
    $stmt->bind_param("ss", $imagePath, $product['name']);
    
    if ($stmt->execute()) {
        echo "Updated: {$product['name']} -> {$imagePath}\n";
    } else {
        echo "Failed: {$product['name']}\n";
    }
    $stmt->close();
}

$conn->close();
echo "Done!\n";


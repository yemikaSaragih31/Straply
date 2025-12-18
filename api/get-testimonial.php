<?php
require_once '../config/config.php';
header('Content-Type: application/json');

$id = (int)$_GET['id'];
$conn = getDBConnection();

$testimonial = getSingleRow("SELECT * FROM testimonials WHERE id = ?", [$id]);

$conn->close();

if ($testimonial) {
    echo json_encode($testimonial);
} else {
    echo json_encode(['error' => 'Testimonial not found']);
}
?>


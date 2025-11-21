<?php
include '../config/db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Invalid ID");
}

// Pehle testimonial ka image naam fetch karo
$result = $conn->query("SELECT image FROM testimonials WHERE id=$id");
if ($result->num_rows == 0) {
    die("Testimonial not found");
}
$row = $result->fetch_assoc();
$image = $row['image'];

// Testimonial record delete karo
if ($conn->query("DELETE FROM testimonials WHERE id=$id")) {
    // Agar image file hai to delete kar do
    if ($image) {
        $image_path = '../uploads/testimonials/' . $image;
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    // Redirect karo testimonial list page pe
    header("Location: testimonials.php");
    exit;
} else {
    echo "Error deleting testimonial: " . $conn->error;
}
?>

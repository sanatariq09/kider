<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $profession = mysqli_real_escape_string($conn, $_POST['profession']);
    $rating = intval($_POST['rating']);
    $status = intval($_POST['status']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $upload_dir = '../uploads/testimonials/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        } else {
            die("Failed to upload image.");
        }
    }

    // Insert into database
    $sql = "INSERT INTO testimonials (name, profession, image, rating, status, message) 
            VALUES ('$name', '$profession', '$image', $rating, $status, '$message')";

    if (mysqli_query($conn, $sql)) {
        // Redirect to testimonials list page
        header("Location: testimonials.php");
        exit;
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>

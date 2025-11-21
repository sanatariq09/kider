<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    if ($id <= 0) {
        die("Invalid ID");
    }

    // Sanitize inputs
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $profession = mysqli_real_escape_string($conn, $_POST['profession']);
    $rating = intval($_POST['rating']);
    $status = intval($_POST['status']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Fetch existing record to get current image
    $existing = $conn->query("SELECT image FROM testimonials WHERE id=$id");
    if ($existing->num_rows == 0) {
        die("Testimonial not found");
    }
    $row = $existing->fetch_assoc();
    $current_image = $row['image'];

    // Handle new image upload if exists
    $image = $current_image;
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $upload_dir = '../uploads/testimonials/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;

            // Optional: delete old image file if exists
            if ($current_image && file_exists($upload_dir . $current_image)) {
                unlink($upload_dir . $current_image);
            }
        } else {
            die("Failed to upload image.");
        }
    }

    // Update the record
    $sql = "UPDATE testimonials SET
            name = '$name',
            profession = '$profession',
            image = '$image',
            rating = $rating,
            status = $status,
            message = '$message'
            WHERE id = $id";

    if ($conn->query($sql)) {
        header("Location: testimonials.php");
        exit;
    } else {
        echo "Database error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>

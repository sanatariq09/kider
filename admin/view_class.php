<?php
// Include database connection
include 'config/dbc.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escape and collect form inputs
    $title             = mysqli_real_escape_string($conn, $_POST['title']);
    $description       = mysqli_real_escape_string($conn, $_POST['description']);
    $teacher_id        = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $age_min           = mysqli_real_escape_string($conn, $_POST['age_min']);
    $age_max           = mysqli_real_escape_string($conn, $_POST['age_max']);
    $start_time        = mysqli_real_escape_string($conn, $_POST['start_time']);
    $duration_minutes  = mysqli_real_escape_string($conn, $_POST['duration_minutes']);
    $capacity          = mysqli_real_escape_string($conn, $_POST['capacity']);
    $price             = mysqli_real_escape_string($conn, $_POST['price']);

    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        } else {
            die("Failed to upload image.");
        }
    }

    // Insert into classes table
    $sql = "INSERT INTO classes 
            (title, description, teacher_id, age_min, age_max, start_time, duration_minutes, capacity, price, image, created_at, updated_at)
            VALUES 
            ('$title', '$description', '$teacher_id', '$age_min', '$age_max', '$start_time', '$duration_minutes', '$capacity', '$price', '$image', NOW(), NOW())";

    if (mysqli_query($conn, $sql)) {
        // Redirect to class list
        header('Location: classes.php');
        exit;
    } else {
        die('Database Error: ' . mysqli_error($conn));
    }
} else {
    die('Invalid request.');
}
?>

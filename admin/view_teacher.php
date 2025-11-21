<?php
// Include database connection
include '../config/db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form inputs safely
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $bio     = mysqli_real_escape_string($conn, $_POST['bio']);

    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;

        // Move uploaded file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        } else {
            die("Failed to upload image.");
        }
    }

    // Insert data into teachers table
    $sql = "INSERT INTO teachers (name, email, phone, subject, bio, image) 
            VALUES ('$name', '$email', '$phone', '$subject', '$bio', '$image')";

    if (mysqli_query($conn, $sql)) {
        // Redirect to teachers list
        header("Location: teachers.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>

<?php
require 'config/dbC.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $age_min = intval($_POST['age_min']);
    $age_max = intval($_POST['age_max']);
    $capacity = intval($_POST['capacity']);
    $start_time = $_POST['start_time'] ?? '';
    $duration_minutes = intval($_POST['duration_minutes']);
    $price = floatval($_POST['price']);
    $old_image = $_POST['old_image'] ?? '';

    // Handle image upload
    $image_name = $old_image;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = 'class_' . time() . '.' . $ext;
        $target_path = 'uploads/' . $image_name;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            die("Failed to upload image.");
        }
        // Remove old image
        if (!empty($old_image) && file_exists('uploads/' . $old_image)) {
            unlink('uploads/' . $old_image);
        }
    }

    // Update query
    $stmt = $conn->prepare("UPDATE classes SET title=?, description=?, age_min=?, age_max=?, capacity=?, start_time=?, duration_minutes=?, price=?, image=? WHERE id=?");
    $stmt->bind_param("ssiiisdisi", $title, $description, $age_min, $age_max, $capacity, $start_time, $duration_minutes, $price, $image_name, $id);

    if ($stmt->execute()) {
        header("Location: classes.php?msg=updated");
        exit;
    } else {
        die("Update failed: " . $stmt->error);
    }
}

<?php
require 'config/dbc.php';

// Ensure uploads folder exists
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? '';
    $title = $_POST['title'] ?? '';
    $subtitle = $_POST['subtitle'] ?? '';
    $btn_text1 = $_POST['btn_text1'] ?? '';
    $btn_link1 = $_POST['btn_link1'] ?? '';
    $btn_text2 = $_POST['btn_text2'] ?? '';
    $btn_link2 = $_POST['btn_link2'] ?? '';
    $status = $_POST['status'] ?? 1;

    // Fetch old image
    $query = mysqli_query($conn, "SELECT image FROM sliders WHERE id='$id'") or die(mysqli_error($conn));
    $row = mysqli_fetch_assoc($query);
    $old_image = $row['image'] ?? '';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_path = 'uploads/' . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            if (!empty($old_image) && file_exists('uploads/' . $old_image)) {
                unlink('uploads/' . $old_image);
            }
        } else {
            die("Error uploading image.");
        }
    } else {
        $image_name = $old_image;
    }

    // Update query
    $sql = "UPDATE sliders SET 
                title = '$title',
                subtitle = '$subtitle',
                btn_text1 = '$btn_text1',
                btn_link1 = '$btn_link1',
                btn_text2 = '$btn_text2',
                btn_link2 = '$btn_link2',
                image = '$image_name',
                status = '$status'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: sliders.php");
        exit;
    } else {
        die('Database Error: ' . mysqli_error($conn));
    }
}
?>

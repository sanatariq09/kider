<?php
require 'config/dbc.php';

// Prevent double insert (in case of accidental reload)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: sliders.php");
    exit;
}

$title      = trim($_POST['title'] ?? '');
$subtitle   = trim($_POST['subtitle'] ?? '');
$btn_text1  = trim($_POST['btn_text1'] ?? '');
$btn_link1  = trim($_POST['btn_link1'] ?? '');
$btn_text2  = trim($_POST['btn_text2'] ?? '');
$btn_link2  = trim($_POST['btn_link2'] ?? '');

// Initialize image name
$image = '';

// Check and upload image
if (!empty($_FILES['image']['name'])) {
    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = time() . '_' . basename($_FILES['image']['name']);
    $target_path = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
        $image = $file_name;
    } else {
        die("Error uploading image. Please check folder permissions.");
    }
}

// Insert safely using prepared statements
$stmt = $conn->prepare("INSERT INTO sliders (title, subtitle, image, btn_text1, btn_link1, btn_text2, btn_link2) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $title, $subtitle, $image, $btn_text1, $btn_link1, $btn_text2, $btn_link2);

if (!$stmt->execute()) {
    die("Database Error: " . $stmt->error);
}

// Redirect after success
header("Location: sliders.php");
exit;
?>

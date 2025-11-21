<?php
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $child_name  = trim($_POST['child_name'] ?? '');
    $child_age   = trim($_POST['child_age'] ?? '');
    $message     = trim($_POST['message'] ?? '');
    $created_name = 'Website User';
    $created_at  = date('Y-m-d H:i:s');

    // Handle image upload
    $image_path = NULL;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid('appt_') . '.' . $ext;
        $upload_dir = 'img/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $image_path = $upload_dir . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, child_name, child_age, message, created_name, created_at, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $name, $email, $phone, $child_name, $child_age, $message, $created_name, $created_at, $image_path);

    if ($stmt->execute()) {
        header("Location: index.php?success=1");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
    exit;
}

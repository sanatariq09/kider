<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!$id || !$name || !$email || !$message) {
        // Missing required fields
        header("Location: edit_message.php?id=$id&error=Please fill all required fields");
        exit;
    }

    // Prepare update query
    $sql = "UPDATE contact_message SET name=?, email=?, subject=?, message=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssi', $name, $email, $subject, $message, $id);

    if ($stmt->execute()) {
        header("Location: Contact.php?success=Message updated successfully");
        exit;
    } else {
        header("Location: edit_message.php?id=$id&error=Failed to update message");
        exit;
    }
} else {
    header("Location: Contact.php");
    exit;
}

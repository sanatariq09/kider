<?php
include '../config/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sql = "DELETE FROM contact_message WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        header("Location: Contact.php?success=Message deleted successfully");
        exit;
    } else {
        header("Location: Contact.php?error=Failed to delete message");
        exit;
    }
} else {
    header("Location: Contact.php?error=Invalid message ID");
    exit;
}

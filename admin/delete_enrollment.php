<?php
include '../config/db.php';

// Get the enrollment ID from query string
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    die("Invalid enrollment ID.");
}

// Delete the enrollment record
$sql = "DELETE FROM enrollments WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    // Redirect back to enrollments list after deletion
    header("Location: enrollments.php?deleted=1");
    exit;
} else {
    die("Database error: " . mysqli_error($conn));
}
?>

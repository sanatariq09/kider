<?php
require 'config/dbc.php'; // this defines $conn

$id = $_GET['id'] ?? 0;

// Fetch teacher first to get image name
$query = mysqli_query($conn, "SELECT image FROM teachers WHERE id = $id");
$row = mysqli_fetch_assoc($query);

if ($row) {
    $image = $row['image'];

    // Delete image file if exists
    if (!empty($image) && file_exists("uploads/" . $image)) {
        unlink("uploads/" . $image);
    }

    // Delete record from database
    mysqli_query($conn, "DELETE FROM teachers WHERE id = $id") or die(mysqli_error($conn));
}

// Redirect back to teachers page
header("Location: teachers.php");
exit;
?>

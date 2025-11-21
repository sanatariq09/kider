<?php
require 'config/dbc.php';

$id = $_GET['id'] ?? 0;

// Fetch slider first to get image name
$query = mysqli_query($conn, "SELECT image FROM sliders WHERE id = $id");
$row = mysqli_fetch_assoc($query);

if ($row) {
    $image = $row['image'];

    // Delete image file if exists
    if (!empty($image) && file_exists("uploads/" . $image)) {
        unlink("uploads/" . $image);
    }

    // Delete record from database
    mysqli_query($conn, "DELETE FROM sliders WHERE id = $id") or die(mysqli_error($conn));
}

// Redirect back to sliders page
header("Location: sliders.php");
exit;
?>

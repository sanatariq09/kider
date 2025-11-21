<?php
require 'config/dbc.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get old image name (optional)
    $result = mysqli_query($conn, "SELECT image FROM classes WHERE id=$id");
    $row = mysqli_fetch_assoc($result);

    // Delete image from uploads folder if it exists
    if (!empty($row['image']) && file_exists('uploads/' . $row['image'])) {
        unlink('uploads/' . $row['image']);
    }

    // Delete class from database
    $delete = mysqli_query($conn, "DELETE FROM classes WHERE id=$id");

    if ($delete) {
        header("Location: classes.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}
?>

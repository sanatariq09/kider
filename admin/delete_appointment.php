<?php
require 'config/dbc.php';

// Get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Validate ID
if ($id <= 0) {
    die("Invalid appointment ID.");
}

// Delete appointment
$query = "DELETE FROM appointments WHERE id = $id";
if (mysqli_query($connection, $query)) {
    // Redirect back to appointments list
    header("Location: appointments.php?deleted=1");
    exit();
} else {
    die("Error deleting appointment: " . mysqli_error($connection));
}
?>

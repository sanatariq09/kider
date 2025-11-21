<?php
require 'config/dbc.php';

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($connection, $_POST['name'] ?? '');
    $email = mysqli_real_escape_string($connection, $_POST['email'] ?? '');
    $phone = mysqli_real_escape_string($connection, $_POST['phone'] ?? '');
    $child_name = mysqli_real_escape_string($connection, $_POST['child_name'] ?? '');
    $message = mysqli_real_escape_string($connection, $_POST['message'] ?? '');
    $created_name = mysqli_real_escape_string($connection, $_POST['created_name'] ?? '');

    // Validate ID
    if ($id <= 0) {
        die("Invalid appointment ID.");
    }

    // Update query
    $query = "
        UPDATE appointments 
        SET 
            name = '$name',
            email = '$email',
            phone = '$phone',
            child_name = '$child_name',
            message = '$message',
            created_name = '$created_name'
        WHERE id = $id
        LIMIT 1
    ";

    if (mysqli_query($connection, $query)) {
        // Redirect to list page with success message
        header("Location: appointments.php?updated=1");
        exit();
    } else {
        die("Database error: " . mysqli_error($connection));
    }

} else {
    die("Invalid request method.");
}
?>

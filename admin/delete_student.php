<?php
require 'config/dbc.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // ID ko safe integer banaya

    if ($id > 0) {
        // Check agar student exist karta hai
        $check = mysqli_query($connection, "SELECT * FROM students WHERE id = $id");
        if (mysqli_num_rows($check) > 0) {
            $delete = mysqli_query($connection, "DELETE FROM students WHERE id = $id");
            if ($delete) {
                header("Location: students.php?msg=deleted");
                exit;
            } else {
                die("Error deleting record: " . mysqli_error($connection));
            }
        } else {
            die("Student not found.");
        }
    } else {
        die("Invalid student ID.");
    }
} else {
    die("No student ID provided.");
}
?>

<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id  = intval($_POST['student_id'] ?? 0);
    $class_id    = intval($_POST['class_id'] ?? 0);
    $status      = $_POST['status'] ?? '';
    $enrolled_at = $_POST['enrolled_at'] ?? '';

    if ($student_id <= 0 || $class_id <= 0 || empty($status) || empty($enrolled_at)) {
        die("All fields are required.");
    }

    $valid_statuses = ['Enrolled', 'Pending', 'Cancelled'];
    if (!in_array($status, $valid_statuses)) {
        die("Invalid status.");
    }

    // Escape values
    $status_safe      = mysqli_real_escape_string($conn, $status);
    $enrolled_at_safe = mysqli_real_escape_string($conn, $enrolled_at);

    $sql = "INSERT INTO enrollments (student_id, class_id, status, enrolled_at)
            VALUES ($student_id, $class_id, '$status_safe', '$enrolled_at_safe')";

    if (mysqli_query($conn, $sql)) {
        header("Location: enrollments.php?added=1");
        exit;
    } else {
        die("Database error: " . mysqli_error($conn));
    }
} else {
    die("Invalid request.");
}
?>

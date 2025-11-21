<?php
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = intval($_POST['id'] ?? 0);
    $student_id  = intval($_POST['student_id'] ?? 0);
    $class_id    = intval($_POST['class_id'] ?? 0);
    $status      = $_POST['status'] ?? '';
    $enrolled_at = $_POST['enrolled_at'] ?? '';

    if ($id <= 0 || $student_id <= 0 || $class_id <= 0 || empty($status) || empty($enrolled_at)) {
        die("All fields are required.");
    }

    $valid_statuses = ['Enrolled', 'Pending', 'Cancelled'];
    if (!in_array($status, $valid_statuses)) {
        die("Invalid status.");
    }

    // Escape values
    $status_safe      = mysqli_real_escape_string($conn, $status);
    $enrolled_at_safe = mysqli_real_escape_string($conn, $enrolled_at);

    $sql = "UPDATE enrollments 
            SET student_id=$student_id, class_id=$class_id, status='$status_safe', enrolled_at='$enrolled_at_safe'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: enrollments.php?updated=1");
        exit;
    } else {
        die("Database error: " . mysqli_error($conn));
    }
} else {
    die("Invalid request.");
}
?>

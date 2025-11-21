<?php
// Include database connection
include 'config/dbc.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Collect form inputs safely
    $title             = $_POST['title'] ?? '';
    $description       = $_POST['description'] ?? '';
    $teacher_id        = $_POST['teacher_id'] ?? 0;
    $age_min           = $_POST['age_min'] ?? 0;
    $age_max           = $_POST['age_max'] ?? 0;
    $start_time_input  = $_POST['start_time'] ?? ''; // expects HH:MM
    $duration_minutes  = $_POST['duration_minutes'] ?? 0;
    $capacity          = $_POST['capacity'] ?? 0;
    $price             = $_POST['price'] ?? 0;

    // Convert start_time to full DATETIME (use today's date)
    $start_time = date('Y-m-d') . ' ' . $start_time_input . ':00';

    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_file = $upload_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image = $image_name;
        } else {
            die("Failed to upload image.");
        }
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO classes 
        (title, description, teacher_id, age_min, age_max, start_time, duration_minutes, capacity, price, image, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind parameters (s = string, i = integer, d = double)
    $stmt->bind_param(
        "ssiiisiiis", 
        $title, 
        $description, 
        $teacher_id, 
        $age_min, 
        $age_max, 
        $start_time, 
        $duration_minutes, 
        $capacity, 
        $price, 
        $image
    );

    // Execute statement
    if ($stmt->execute()) {
        header('Location: classes.php');
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}
?>

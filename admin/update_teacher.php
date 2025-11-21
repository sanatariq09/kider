<?php
// ✅ Always use correct path to include the database connection
require __DIR__ . '/config/dbc.php';

// ✅ Ensure connection exists
if (!isset($connection) || !$connection) {
    // Try to create connection if not already made
    $connection = mysqli_connect("localhost", "root", "", "kider");
    if (!$connection) {
        die("Database connection failed: " . mysqli_connect_error());
    }
}

// Ensure uploads folder exists
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id             = $_POST['id'] ?? '';
    $name           = $_POST['name'] ?? '';
    $email          = $_POST['email'] ?? '';
    $phone          = $_POST['phone'] ?? '';
    $subject        = $_POST['subject'] ?? '';
    $designation    = $_POST['designation'] ?? '';
    $bio            = $_POST['bio'] ?? '';
    $facebook_link  = $_POST['facebook_link'] ?? '';
    $twitter_link   = $_POST['twitter_link'] ?? '';
    $instagram_link = $_POST['instagram_link'] ?? '';
    $status         = $_POST['status'] ?? 1;

    // Fetch old image
    $query = mysqli_query($connection, "SELECT image FROM teachers WHERE id='$id'");
    $row = mysqli_fetch_assoc($query);
    $old_image = $row['image'] ?? '';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target_path = 'uploads/' . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            if (!empty($old_image) && file_exists('uploads/' . $old_image)) {
                unlink('uploads/' . $old_image);
            }
        } else {
            die("❌ Error uploading image.");
        }
    } else {
        $image_name = $old_image;
    }

    // Update teacher record
    $sql = "
        UPDATE teachers SET 
            name = '$name',
            email = '$email',
            phone = '$phone',
            subject = '$subject',
            designation = '$designation',
            bio = '$bio',
            facebook_link = '$facebook_link',
            twitter_link = '$twitter_link',
            instagram_link = '$instagram_link',
            image = '$image_name',
            status = '$status'
        WHERE id = '$id'
    ";

    if (mysqli_query($connection, $sql)) {
        header("Location: teachers.php?success=1");
        exit;
    } else {
        die('❌ Database Error: ' . mysqli_error($connection));
    }
}
?>

<?php
require 'config/dbc.php'; // $conn defined yaha
session_start();

// Set created_name (from admin login session or default)
$created_name = $_SESSION['admin_name'] ?? 'Admin';

if (isset($_POST['save'])) {
    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];
    $child_name  = $_POST['child_name'];
    $child_age   = $_POST['child_age'];
    $message     = $_POST['message'];

    // Handle image upload
$upload_dir = 'uploads/'; // admin/uploads
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

$image_name = uniqid('appt_') . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
$image_path = $upload_dir . $image_name;

if (move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
    // $image_path now = "uploads/appt_xxx.jpg"
} else {
    $image_path = NULL; // fallback
}

    // Prepared statement using $conn
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, child_name, child_age, message, created_name, created_at, image) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $child_name, $child_age, $message, $created_name, $image_path);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment Added Successfully'); window.location='appointments.php';</script>";
    } else {
        echo "<script>alert('Error while saving appointment: " . $stmt->error . "');</script>";
    }

    $stmt->close();
}
?>

<!-- begin header -->
<?php include 'partials/header.php'; ?>
<!-- end header -->

<!-- begin sidebar -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar -->

<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Add New Appointment</h2>
    </div>

    <div class="col-md-12">
      <div class="grid simple">
        <div class="grid-body no-border">
          <form method="POST" enctype="multipart/form-data">
            <div class="row column-seperation">
              <!-- LEFT SIDE -->
              <div class="col-md-6">
                <h4>Parent Information</h4>
                <input name="name" type="text" class="form-control mb-2" placeholder="Parent Full Name" required>
                <input name="email" type="email" class="form-control mb-2" placeholder="Parent Email" required>
                <input name="phone" type="text" class="form-control mb-2" placeholder="Parent Phone Number" required>
              </div>

              <!-- RIGHT SIDE -->
              <div class="col-md-6">
                <h4>Child Information</h4>
                <input name="child_name" type="text" class="form-control mb-2" placeholder="Child Name" required>
                <input name="child_age" type="text" class="form-control mb-2" placeholder="Child Age">
                <textarea name="message" rows="4" class="form-control mb-2" placeholder="Message or Notes"></textarea>
                <label>Upload Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
              </div>
            </div>

            <div class="form-actions mt-3">
              <button type="submit" name="save" class="btn btn-danger btn-cons">
                <i class="fa fa-save"></i> Save
              </button>
              <a href="appointments.php" class="btn btn-primary btn-cons">
                <i class="fa fa-times"></i> Cancel
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- END PAGE CONTAINER -->

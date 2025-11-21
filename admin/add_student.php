<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->

<!-- begin sidebar here -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<?php include 'config/dbc.php'; ?>

<!-- BEGIN PAGE CONTAINER -->
<div class="page-content">
  <div class="content">
    <!-- PAGE TITLE -->
    <div class="page-title">
      <h2>Add New Student</h2>
    </div>

    <!-- PAGE CONTENT -->
    <div class="col-md-12">
      <div class="grid simple">
        <div class="grid-body no-border">
          <form method="POST" enctype="multipart/form-data">
            <div class="row column-seperation">
              <!-- LEFT SIDE -->
              <div class="col-md-6">
                <h4>Student Information</h4>

                <div class="row form-row">
                  <div class="col-md-12">
                    <input name="first_name" type="text" class="form-control" placeholder="First Name" required>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <input name="last_name" type="text" class="form-control" placeholder="Last Name" required>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Date of Birth</label>
                    <input name="dob" type="date" class="form-control" required>
                  </div>
                </div>
              </div>

              <!-- RIGHT SIDE -->
              <div class="col-md-6">
                <h4>Parent Information</h4>

                <div class="row form-row">
                  <div class="col-md-12">
                    <input name="parent_email" type="email" class="form-control" placeholder="Parent Email" required>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <input name="parent_phone" type="text" class="form-control" placeholder="Parent Phone Number" required>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" name="save" class="btn btn-danger btn-cons">
                <i class="fa fa-save"></i> Save
              </button>
              <a href="students.php" class="btn btn-primary btn-cons">
                <i class="fa fa-times"></i> Cancel
              </a>
            </div>
          </form>

          <?php
          if (isset($_POST['save'])) {
              // Collect form inputs
              $first_name = $_POST['first_name'] ?? '';
              $last_name = $_POST['last_name'] ?? '';
              $dob = $_POST['dob'] ?? '';
              $parent_email = $_POST['parent_email'] ?? '';
              $parent_phone = $_POST['parent_phone'] ?? '';

              // Prepare and execute insert statement
              $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, dob, parent_email, parent_phone, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
              if ($stmt === false) {
                  die("Prepare failed: " . $conn->error);
              }

              $stmt->bind_param("sssss", $first_name, $last_name, $dob, $parent_email, $parent_phone);

              if ($stmt->execute()) {
                  echo "<script>alert('Student Added Successfully'); window.location='students.php';</script>";
              } else {
                  echo "<script>alert('Error while saving student: " . $stmt->error . "');</script>";
              }

              $stmt->close();
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- END PAGE CONTAINER -->

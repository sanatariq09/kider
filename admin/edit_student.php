<?php 
require 'config/dbc.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
  die("Invalid student ID");
}

// Fetch student record
$query = mysqli_query($connection, "SELECT * FROM students WHERE id = $id") or die(mysqli_error($connection));
$row = mysqli_fetch_assoc($query);

if (!$row) {
  die("Student not found.");
}
?>

<!-- begin header -->
<?php include 'partials/header.php'; ?>
<!-- end header -->
<!-- begin sidebar -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar -->

<!-- PAGE CONTENT -->
<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Edit Student</h2>
    </div>

    <form name="formEdit" id="formEdit" method="POST" action="update_student.php">
      <input type="hidden" name="id" value="<?php echo $id; ?>">

      <div class="col-md-14">
        <div class="grid simple">
          <div class="grid-body no-border">
            <div class="row">
              <div class="col-md-12">
                <div class="grid simple">
                  <div class="grid-body no-border">
                    <div class="row column-seperation">

                      <!-- LEFT SIDE -->
                      <div class="col-md-6">
                        <h4>Personal Information</h4>

                        <div class="row form-row">
                          <div class="col-md-6">
                            <input name="first_name" type="text" class="form-control" placeholder="First Name"
                              value="<?php echo htmlspecialchars($row['first_name']); ?>">
                          </div>
                          <div class="col-md-6">
                            <input name="last_name" type="text" class="form-control" placeholder="Last Name"
                              value="<?php echo htmlspecialchars($row['last_name']); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <label>Date of Birth</label>
                            <input name="dob" type="date" class="form-control"
                              value="<?php echo htmlspecialchars($row['dob']); ?>">
                          </div>
                        </div>
                      </div>

                      <!-- RIGHT SIDE -->
                      <div class="col-md-6">
                        <h4>Parent Information</h4>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="parent_email" type="email" class="form-control" placeholder="Parent Email"
                              value="<?php echo htmlspecialchars($row['parent_email']); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="parent_phone" type="text" class="form-control" placeholder="Parent Phone"
                              value="<?php echo htmlspecialchars($row['parent_phone']); ?>">
                          </div>
                        </div>
                      </div>

                    </div>
                  </div>
                </div>

                <div class="form-actions">
                  <button class="btn btn-danger btn-cons" type="submit">
                    <i class="fa fa-save"></i> Update
                  </button>
                  <a href="students.php" class="btn btn-primary btn-cons">
                    <i class="fa fa-times"></i> Cancel
                  </a>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </form>

  </div>
</div>
<!-- END PAGE CONTENT -->
</body>
</html>

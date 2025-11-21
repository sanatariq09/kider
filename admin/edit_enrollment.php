<?php
include '../config/db.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("Invalid enrollment ID");

// Fetch the enrollment record
$row = $conn->query("SELECT * FROM enrollments WHERE id=$id")->fetch_assoc();
if (!$row) die("Enrollment not found");

include 'partials/header.php';
include 'partials/sidebar.php';
?>

<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Edit Enrollment</h2>
    </div>

    <div class="col-md-12">
      <div class="grid simple">
        <div class="grid-body no-border">
          <form action="update_enrollment.php" method="POST">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">

            <div class="row column-seperation">
              <div class="col-md-6">

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Student</label>
                    <select name="student_id" class="form-control" required>
                      <option value="">Select Student</option>
                      <?php
                      $students = $conn->query("SELECT id, first_name, last_name FROM students ORDER BY first_name");
                      while ($s = $students->fetch_assoc()) {
                        $selected = ($s['id'] == $row['student_id']) ? 'selected' : '';
                        echo "<option value='{$s['id']}' $selected>{$s['first_name']} {$s['last_name']}</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Class</label>
                    <select name="class_id" class="form-control" required>
                      <option value="">Select Class</option>
                      <?php
                      $classes = $conn->query("SELECT id, title FROM classes ORDER BY title");
                      while ($c = $classes->fetch_assoc()) {
                        $selected = ($c['id'] == $row['class_id']) ? 'selected' : '';
                        echo "<option value='{$c['id']}' $selected>{$c['title']}</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                      <?php
                      $statuses = ['Enrolled', 'Pending', 'Cancelled'];
                      foreach ($statuses as $status) {
                        $selected = ($row['status'] == $status) ? 'selected' : '';
                        echo "<option value='$status' $selected>$status</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Enrolled At</label>
                    <input type="datetime-local" name="enrolled_at" class="form-control"
                      value="<?= date('Y-m-d\TH:i', strtotime($row['enrolled_at'])); ?>" required>
                  </div>
                </div>

              </div>
            </div>

            <div class="form-actions mt-3">
              <button type="submit" class="btn btn-danger btn-cons"><i class="fa fa-save"></i> Update</button>
              <a href="enrollments.php" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel</a>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

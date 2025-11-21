<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>
<?php include '../config/db.php'; ?>

<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Add Enrollment</h2>
    </div>

    <div class="col-md-12">
      <div class="grid simple">
        <div class="grid-body no-border">
          <form action="save_enrollment.php" method="POST">
            <div class="row column-seperation">

              <div class="col-md-6">
                <h4>Enrollment Info</h4>

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Student</label>
                    <select name="student_id" class="form-control" required>
                      <option value="">Select Student</option>
                      <?php
                        $students = $conn->query("SELECT id, first_name, last_name FROM students ORDER BY first_name");
                        while ($s = $students->fetch_assoc()) {
                          echo "<option value='{$s['id']}'>{$s['first_name']} {$s['last_name']}</option>";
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
                          echo "<option value='{$c['id']}'>{$c['title']}</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                      <option value="Enrolled">Enrolled</option>
                      <option value="Pending">Pending</option>
                      <option value="Cancelled">Cancelled</option>
                    </select>
                  </div>
                </div>

                <div class="row form-row">
                  <div class="col-md-12">
                    <label>Enrolled At</label>
                    <input type="datetime-local" name="enrolled_at" class="form-control" required>
                  </div>
                </div>

              </div>

            </div>

            <div class="form-actions mt-3">
              <button type="submit" class="btn btn-danger btn-cons"><i class="fa fa-save"></i> Save</button>
              <a href="enrollments.php" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel</a>
            </div>

          </form>
        </div>
      </div>
    </div>

  </div>
</div>

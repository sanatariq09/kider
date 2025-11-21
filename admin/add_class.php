<?php
require '../config/db.php';

// Fetch teachers for dropdown
$teachers = $conn->query("SELECT id, name FROM teachers ORDER BY name ASC");
?>

<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->

<!-- begin sidebar here -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Add New Class</h2>
    </div>

    <form action="save_class.php" method="POST" enctype="multipart/form-data">
      <div class="col-md-12">
        <div class="grid simple card shadow-sm border-0 p-4">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Class Title</label>
                <input type="text" name="title" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                <label>Teacher</label>
                <select name="teacher_id" class="form-control" required>
                  <option value="">-- Select Teacher --</option>
                  <?php while($teacher = $teachers->fetch_assoc()): ?>
                    <option value="<?= $teacher['id'] ?>"><?= htmlspecialchars($teacher['name']) ?></option>
                  <?php endwhile; ?>
                </select>
              </div>

              <div class="form-group mb-3">
                <label>Age Group</label>
                <div class="d-flex gap-2">
                  <input type="number" name="age_min" class="form-control" placeholder="Min Age" required>
                  <input type="number" name="age_max" class="form-control" placeholder="Max Age" required>
                </div>
              </div>

              <div class="form-group mb-3">
                <label>Start Time</label>
                <input type="time" name="start_time" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                <label>Duration (Minutes)</label>
                <input type="number" name="duration_minutes" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                <label>Capacity</label>
                <input type="number" name="capacity" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                <label>Price ($)</label>
                <input type="number" name="price" class="form-control" step="0.01" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label>Class Image</label>
                <input type="file" name="image" class="form-control" required>
              </div>

              <div class="form-group mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                  <option value="1">Active</option>
                  <option value="0">Inactive</option>
                </select>
              </div>
            </div>
          </div>

          <div class="form-actions mt-3">
            <button type="submit" class="btn btn-success btn-cons"><i class="fa fa-save"></i> Save</button>
            <a href="classes.php" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel</a>
          </div>

        </div>
      </div>
    </form>

  </div>
</div>

</body>
</html>

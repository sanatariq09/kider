<?php
require 'config/dbC.php'; // Connection file ($conn)

// Get class ID safely
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) die("Invalid class ID");

// Fetch class record
$query = mysqli_query($conn, "SELECT * FROM classes WHERE id = $id") or die(mysqli_error($conn));
$row = mysqli_fetch_assoc($query);
if (!$row) die("Class not found.");
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="page-content">
  <div class="content">
    <div class="page-title">
      <h2>Edit Class</h2>
    </div>

    <form name="formEdit" id="formEdit" method="POST" action="update_class.php" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $id ?>">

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
                        <h4>Class Information</h4>
                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="title" type="text" class="form-control" placeholder="Class Title"
                              value="<?= htmlspecialchars($row['title']); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <textarea name="description" rows="4" class="form-control" placeholder="Description"><?= htmlspecialchars($row['description']); ?></textarea>
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-6">
                            <input name="age_min" type="number" class="form-control" placeholder="Min Age"
                              value="<?= htmlspecialchars($row['age_min']); ?>">
                          </div>
                          <div class="col-md-6">
                            <input name="age_max" type="number" class="form-control" placeholder="Max Age"
                              value="<?= htmlspecialchars($row['age_max']); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="capacity" type="number" class="form-control" placeholder="Capacity"
                              value="<?= htmlspecialchars($row['capacity']); ?>">
                          </div>
                        </div>
                      </div>

                      <!-- RIGHT SIDE -->
                      <div class="col-md-6">
                        <h4>Schedule & Price</h4>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <label>Start Time</label>
                            <input name="start_time" type="datetime-local" class="form-control"
                              value="<?= isset($row['start_time']) ? date('Y-m-d\TH:i', strtotime($row['start_time'])) : ''; ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="duration_minutes" type="number" class="form-control" placeholder="Duration (minutes)"
                              value="<?= htmlspecialchars($row['duration_minutes']); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="price" type="number" step="0.01" class="form-control" placeholder="Price"
                              value="<?= htmlspecialchars($row['price']); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <label>Current Image:</label><br>
                            <?php if (!empty($row['image']) && file_exists('uploads/' . $row['image'])): ?>
                                <img src="uploads/<?= $row['image']; ?>" width="120" height="120" style="border-radius:10px; margin-bottom:10px;"><br>
                            <?php else: ?>
                                <p style="color: gray;">No image uploaded</p>
                            <?php endif; ?>

                            <label>Change Image:</label>
                            <input type="file" name="image" class="form-control">
                            <input type="hidden" name="old_image" value="<?= $row['image']; ?>">
                          </div>
                        </div>

                      </div>

                    </div>
                  </div>
                </div>

                <div class="form-actions mt-3">
                  <button class="btn btn-danger btn-cons" type="submit">
                    <i class="fa fa-save"></i> Update
                  </button>
                  <a href="classes.php" class="btn btn-primary btn-cons">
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

</body>
</html>

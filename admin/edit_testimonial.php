<?php 
include '../config/db.php'; 

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Invalid Testimonial ID");
}

$query = $conn->query("SELECT * FROM testimonials WHERE id=$id");
if ($query->num_rows == 0) {
    die("Testimonial not found");
}
$row = $query->fetch_assoc();
?>

<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->

<!-- begin sidebar here -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<!-- BEGIN PAGE CONTAINER-->
<div class="page-content">
  <div class="content">
    <div class="page-title mb-4">
      <h2 class="fw-bold text-primary">Edit Testimonial</h2>
    </div>

    <form method="POST" action="update_testimonial.php" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $id ?>">

      <div class="col-md-12">
        <div class="grid simple card shadow-sm border-0" 
             style="background:#f9fafc; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
          <div class="grid-body no-border">
            <div class="row column-seperation">
              
              <div class="col-md-6">
                <h4 class="text-secondary mb-3">Basic Information</h4>

                <div class="mb-3">
                  <input name="name" type="text" class="form-control" placeholder="Client Name" required
                    value="<?= htmlspecialchars($row['name']); ?>">
                </div>

                <div class="mb-3">
                  <input name="profession" type="text" class="form-control" placeholder="Profession" required
                    value="<?= htmlspecialchars($row['profession']); ?>">
                </div>

                <div class="mb-3">
                  <label>Upload Image</label>
                  <input name="image" type="file" class="form-control">
                  <?php if (!empty($row['image'])): ?>
                    <br>
                    <img src="../uploads/testimonials/<?= htmlspecialchars($row['image']); ?>" alt="Testimonial Image" width="150" style="border-radius:6px; border:1px solid #ccc;">
                  <?php endif; ?>
                </div>

                <div class="mb-3">
                  <label>Rating</label>
                  <select name="rating" class="form-control" required>
                    <option value="">Select Rating</option>
                    <?php
                      for ($i=1; $i<=5; $i++) {
                          $selected = ($row['rating'] == $i) ? 'selected' : '';
                          echo "<option value='$i' $selected>$i Star" . ($i > 1 ? 's' : '') . "</option>";
                      }
                    ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label>Status</label>
                  <select name="status" class="form-control" required>
                    <option value="1" <?= ($row['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                    <option value="0" <?= ($row['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6">
                <h4 class="text-secondary mb-3">Testimonial Message</h4>
                <div class="mb-3">
                  <textarea name="message" rows="10" class="form-control" placeholder="Write testimonial message here..." required><?= htmlspecialchars($row['message']); ?></textarea>
                </div>
              </div>

            </div>
          </div>

          <div class="form-actions mt-4 text-center">
            <button type="submit" class="btn btn-danger btn-cons px-4 py-2 me-2">
              <i class="fa fa-save"></i> Update 
            </button>
            <a href="testimonial.php" class="btn btn-primary btn-cons px-4 py-2">
              <i class="fa fa-times"></i> Cancel 
            </a>
          </div>

        </div>
      </div>
    </form>
  </div>
</div>
<!-- END PAGE CONTAINER -->
<!-- END CONTENT --> 
</body>
</html>

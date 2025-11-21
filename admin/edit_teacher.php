<?php 
require 'config/dbc.php';
$id = $_GET['id'] ?? 0;
$query = mysqli_query($conn, "SELECT * FROM teachers WHERE id=$id") or die(mysqli_error($conn));
$row = mysqli_fetch_array($query);
?>

<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->
<!-- begin sidebar here  -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<!-- BEGIN PAGE CONTAINER-->
<div class="page-content">
  <div class="content">
    <!-- BEGIN PAGE TITLE -->
    <div class="page-title mb-4">
      <h2 class="fw-bold text-primary">Edit Teacher</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- BEGIN PLACE PAGE CONTENT HERE -->
    <form name="formEdit" id="formEdit" method="POST" action="update_teacher.php" enctype="multipart/form-data">
      <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">  

      <div class="col-md-12">
        <div class="grid simple card shadow-sm border-0" 
             style="background:#f9fafc; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
          <div class="grid-body no-border">
            <div class="row column-seperation">
              
              <!-- LEFT SIDE -->
              <div class="col-md-6">
                <h4 class="text-secondary mb-3">Basic Information</h4>    

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="name" id="name" type="text" class="form-control" placeholder="Full Name"
                      value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="email" id="email" type="email" class="form-control" placeholder="Email"
                      value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="phone" id="phone" type="text" class="form-control" placeholder="Phone"
                      value="<?php echo htmlspecialchars($row['phone'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="subject" id="subject" type="text" class="form-control" placeholder="Subject"
                      value="<?php echo htmlspecialchars($row['subject'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="designation" id="designation" type="text" class="form-control" placeholder="Designation"
                      value="<?php echo htmlspecialchars($row['designation'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <textarea name="bio" id="bio" rows="6" class="form-control" placeholder="Short Bio"><?php echo htmlspecialchars($row['bio'] ?? ''); ?></textarea>
                  </div>
                </div>
              </div>

              <!-- RIGHT SIDE -->
              <div class="col-md-6">
                <h4 class="text-secondary mb-3">Teacher Image</h4>
                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input type="file" name="image" id="image" class="form-control">
                    <?php if (!empty($row['image'])): ?>
                      <br>
                      <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Teacher Image" width="150"
                           style="border-radius:6px; border:1px solid #ccc;">
                    <?php endif; ?>
                  </div>
                </div>

                <h4 class="text-secondary mb-3 mt-4">Social Links</h4>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="facebook_link" id="facebook_link" type="text" class="form-control" placeholder="Facebook URL"
                      value="<?php echo htmlspecialchars($row['facebook_link'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="twitter_link" id="twitter_link" type="text" class="form-control" placeholder="Twitter URL"
                      value="<?php echo htmlspecialchars($row['twitter_link'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mb-3">
                  <div class="col-md-12">
                    <input name="instagram_link" id="instagram_link" type="text" class="form-control" placeholder="Instagram URL"
                      value="<?php echo htmlspecialchars($row['instagram_link'] ?? ''); ?>">
                  </div>
                </div>

                <div class="row form-row mt-3">
                  <div class="col-md-12">
                    <select name="status" id="status" class="form-control">
                      <option value="1" <?php echo (($row['status'] ?? 1) == 1) ? 'selected' : ''; ?>>Active</option>
                      <option value="0" <?php echo (($row['status'] ?? 0) == 0) ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <div class="form-actions mt-4 text-center">
            <button id="submit" class="btn btn-danger btn-cons px-4 py-2 me-2" type="submit">
              <i class="fa fa-save"></i> Update 
            </button>
            <a href="teachers.php" class="btn btn-primary btn-cons px-4 py-2" type="button">
              <i class="fa fa-times"></i> Cancel 
            </a>
          </div>

        </div>
      </div>
    </form>

    <script type="text/javascript">
      var frmvalidator  = new Validator("formEdit");
      frmvalidator.addValidation("name","req","Name shouldn't be empty!");
      frmvalidator.addValidation("email","req","Email shouldn't be empty!");
      frmvalidator.addValidation("subject","req","Subject shouldn't be empty!");
    </script>
    <!-- END PLACE PAGE CONTENT HERE -->
  </div>
</div>
<!-- END PAGE CONTAINER -->
<!-- END CONTENT --> 
</body>
</html>

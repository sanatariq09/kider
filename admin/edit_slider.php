<?php 
require __DIR__ . '/config/dbc.php'; // adjust path if needed
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = mysqli_query($conn, "SELECT * FROM sliders WHERE id=$id") or die(mysqli_error($conn));
$row = mysqli_fetch_assoc($query);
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
    <div class="page-title">
      <h2>Edit Slider</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- BEGIN PLACE PAGE CONTENT HERE -->
    <form name="formEdit" id="formEdit" method="POST" action="update_slider.php" enctype="multipart/form-data">
      <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">  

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
                        <h4>Basic Information</h4>    
                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="title" id="title" type="text" class="form-control" placeholder="Title"
                              value="<?php echo htmlspecialchars($row['title'] ?? ''); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="subtitle" id="subtitle" type="text" class="form-control" placeholder="Subtitle"
                              value="<?php echo htmlspecialchars($row['subtitle'] ?? ''); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="btn_text" id="btn_text" type="text" class="form-control" placeholder="Button Text"
                              value="<?php echo htmlspecialchars($row['btn_text'] ?? ''); ?>">
                          </div>
                        </div>

                        <div class="row form-row">
                          <div class="col-md-12">
                            <input name="btn_link" id="btn_link" type="text" class="form-control" placeholder="Button Link"
                              value="<?php echo htmlspecialchars($row['btn_link'] ?? ''); ?>">
                          </div>
                        </div>
                      </div>

                      <!-- RIGHT SIDE -->
                      <div class="col-md-6">
                        <h4>Slider Image</h4>
                        <div class="row form-row">
                          <div class="col-md-12">
                            <input type="file" name="image" id="image" class="form-control">
                            <?php if (!empty($row['image'])): ?>
                              <br>
                              <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Slider Image" width="150"
                                   style="border-radius:6px; border:1px solid #ccc;">
                            <?php endif; ?>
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
                </div>

                <div class="form-actions">
                  <button id="submit" class="btn btn-danger btn-cons" type="submit">
                    <i class="fa fa-save"></i> Update 
                  </button>
                  <a href="sliders.php" class="btn btn-primary btn-cons" type="button">
                    <i class="fa fa-times"></i> Cancel 
                  </a>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </form>

    <script type="text/javascript">
      var frmvalidator  = new Validator("formEdit");
      frmvalidator.addValidation("title","req","Title shouldn't be empty!");
      frmvalidator.addValidation("subtitle","req","Subtitle shouldn't be empty!");
      frmvalidator.addValidation("btn_text","req","Button Text shouldn't be empty!");
      frmvalidator.addValidation("btn_link","req","Button Link shouldn't be empty!");
    </script>
    <!-- END PLACE PAGE CONTENT HERE -->
  </div>
</div>
<!-- END PAGE CONTAINER -->
<!-- END CONTENT --> 
</body>
</html>

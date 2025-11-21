<!-- begin header here -->
  <?php include 'partials/header.php'; ?>
<!-- end header here -->
<!-- begin sidebar here  -->
  <?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here  -->

  <?php include '../config/db.php'; ?>

<!-- BEGIN PAGE CONTAINER-->

<div class="page-content">
  <div class="content">
    <!-- BEGIN PAGE TITLE -->
    <div class="page-title">
      <h2>Add Slider</h2>
    </div>
    <!-- END PAGE TITLE -->

```
<!-- BEGIN PLACE PAGE CONTENT HERE -->
<form name="formSlider" id="formSlider" method="POST" enctype="multipart/form-data" action="store_slider.php">
<div class="col-md-14">
    <div class="grid simple">
      <div class="grid-body no-border">
        <div class="row">
          <div class="col-md-12">
            <div class="grid simple">
              <div class="grid-title no-border"></div>
              <div class="grid-body no-border">
                <div class="row column-seperation">
                  <div class="col-md-6">
                    <h4>Basic Information</h4>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="title" id="title" class="form-control" placeholder="Slider Title" required>
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="subtitle" id="subtitle" class="form-control" placeholder="Subtitle (optional)">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="file" name="image" id="image" class="form-control" required>
                        <small>Upload slider image (jpg, png)</small>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <h4>Button Information</h4>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="btn_text1" id="btn_text1" class="form-control" placeholder="Button 1 Text (e.g., Learn More)">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="btn_link1" id="btn_link1" class="form-control" placeholder="Button 1 Link (URL)">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="btn_text2" id="btn_text2" class="form-control" placeholder="Button 2 Text (optional)">
                      </div>
                    </div>

                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="text" name="btn_link2" id="btn_link2" class="form-control" placeholder="Button 2 Link (optional)">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-actions">
              <button name="save" class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Save </button>
              <a href="view_slider.php" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<?php
if (isset($_POST['save'])) {
  $title = $_POST['title'];
  $subtitle = $_POST['subtitle'];
  $btn_text1 = $_POST['btn_text1'];
  $btn_link1 = $_POST['btn_link1'];
  $btn_text2 = $_POST['btn_text2'];
  $btn_link2 = $_POST['btn_link2'];

  // Upload Image
  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];
  $path = "../uploads/" . $image;
  move_uploaded_file($tmp, $path);

  // Insert into DB
  $sql = "INSERT INTO sliders (title, subtitle, image, btn_text1, btn_link1, btn_text2, btn_link2) 
          VALUES ('$title', '$subtitle', '$image', '$btn_text1', '$btn_link1', '$btn_text2', '$btn_link2')";
  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Slider Added Successfully');window.location='view_slider.php';</script>";
  } else {
    echo "<script>alert('Error: Unable to save slider');</script>";
  }
}
?>

<script type="text/javascript">
  var frmvalidator = new Validator("formSlider");
  frmvalidator.addValid

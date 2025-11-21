<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->

<!-- begin sidebar here -->
<?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here -->

<?php include '../config/db.php'; ?>

<!-- BEGIN PAGE CONTAINER-->
<div class="page-content">
    <div class="content">
        <!-- PAGE TITLE -->
        <div class="page-title">
            <h2>Add New Teacher</h2>
        </div>

        <!-- PLACE PAGE CONTENT HERE -->
        <div class="col-md-12">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <form action="view_teacher.php" method="POST" enctype="multipart/form-data">
                        <div class="row column-seperation">
                            <div class="col-md-6">
                                <h4>Basic Information</h4>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <input name="name" type="text" class="form-control" placeholder="Full Name" required>
                                    </div>
                                </div>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <input name="email" type="email" class="form-control" placeholder="Email Address" required>
                                    </div>
                                </div>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <input name="phone" type="text" class="form-control" placeholder="Phone Number">
                                    </div>
                                </div>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <input name="subject" type="text" class="form-control" placeholder="Subject">
                                    </div>
                                </div>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <label>Upload Image</label>
                                        <input name="image" type="file" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h4>Additional Information</h4>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <textarea name="bio" rows="8" class="form-control" placeholder="Short Bio"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-danger btn-cons"><i class="fa fa-save"></i> Save </button>
                            <a href="teachers.php" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>
<!-- END PAGE CONTAINER -->

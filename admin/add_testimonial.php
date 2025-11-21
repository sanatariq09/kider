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
            <h2>Add New Testimonial</h2>
        </div>

        <!-- PLACE PAGE CONTENT HERE -->
        <div class="col-md-12">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <form action="save_testimonial.php" method="POST" enctype="multipart/form-data">
                        <div class="row column-seperation">
                            <div class="col-md-6">
                                <h4>Basic Information</h4>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <input name="name" type="text" class="form-control" placeholder="Client Name" required>
                                    </div>
                                </div>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <input name="profession" type="text" class="form-control" placeholder="Profession" required>
                                    </div>
                                </div>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <label>Upload Image</label>
                                        <input name="image" type="file" class="form-control">
                                    </div>
                                </div>
                                <div class="row form-row mt-3">
                                    <div class="col-md-12">
                                        <label>Rating</label>
                                        <select name="rating" class="form-control" required>
                                            <option value="">Select Rating</option>
                                            <option value="1">1 Star</option>
                                            <option value="2">2 Stars</option>
                                            <option value="3">3 Stars</option>
                                            <option value="4">4 Stars</option>
                                            <option value="5">5 Stars</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-row mt-3">
                                    <div class="col-md-12">
                                        <label>Status</label>
                                        <select name="status" class="form-control" required>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h4>Testimonial Message</h4>
                                <div class="row form-row">
                                    <div class="col-md-12">
                                        <textarea name="message" rows="10" class="form-control" placeholder="Write testimonial message here..." required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions mt-4">
                            <button type="submit" class="btn btn-danger btn-cons"><i class="fa fa-save"></i> Save </button>
                            <a href="testimonial.php" class="btn btn-primary btn-cons"><i class="fa fa-times"></i> Cancel </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>
<!-- END PAGE CONTAINER -->

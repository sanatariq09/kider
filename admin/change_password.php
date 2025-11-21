<?php include 'config/guard.php'; ?>
<!-- begin header here -->
<?php include 'partials/header.php'; ?>
<!-- end header here -->
<!-- begin sidebar here  -->
  <?php include 'partials/sidebar.php'; ?>
<!-- end sidebar here  -->
 
    <!-- BEGIN PAGE CONTAINER-->
    <div class="page-content">
    <div class="content">
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
            <h2>Change Password</h2>
        </div>
        <!-- END PAGE TITLE -->
        <!-- BEGIN PlACE PAGE CONTENT HERE -->
        <div class="col-md-14">
            <div class="grid simple">
                <div class="grid-body no-border">
                    <div class="row">
        <div class="col-md-12">
          <div class="grid simple">
            <div class="grid-title no-border">
              &nbsp;
            </div>
            <div class="grid-body no-border">
              <div class="row column-seperation">
                <div class="col-md-6">
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="password" name="inputOldPassword" id="inputOldPassword" class="form-control" placeholder="Old Password">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="password" name="inputNewPassword" id="inputNewPassword" class="form-control" placeholder="New Password">
                      </div>
                    </div>
                    <div class="row form-row">
                      <div class="col-md-12">
                        <input type="password" name="inputAgainPassword" id="inputAgainPassword" class="form-control" placeholder="Again Password">
                      </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
       <div class="form-actions">
          <button class="btn btn-danger btn-cons" type="submit"><i class="fa fa-save"></i> Update Password </button>
          <a href="member.html" class="btn btn-primary btn-cons" type="button"><i class="fa fa-times"></i> Cancel </a>
        </div>
        </div>
      </div>
                </div>
            </div>
        </div>
        <!-- END PLACE PAGE CONTENT HERE -->
    </div>
</div>

     <!-- END PAGE CONTAINER -->
</div>
<!-- END CONTENT --> 
</body>
</html>


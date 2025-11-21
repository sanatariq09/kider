<!DOCTYPE html>
<html>
<head>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<meta charset="utf-8" />
<title>Login - Kider School</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<!-- (keep your existing CSS links) -->
<link href="assets/plugins/pace/pace-theme-flash.css" rel="stylesheet" type="text/css" media="screen"/>
<link href="assets/plugins/boostrapv3/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/boostrapv3/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/plugins/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/animate.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/style.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/responsive.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/magic_space.css" rel="stylesheet" type="text/css"/>
<link href="assets/css/custom-icon-set.css" rel="stylesheet" type="text/css"/>
</head>
<body class="error-body no-top lazy" style="background-image: url('assets/img/work.jpg')">
<div class="container">
  <div class="row login-container animated fadeInUp">  
    <div class="col-md-7 col-md-offset-2 tiles white no-padding">
      <div class="p-t-30 p-l-40 p-b-20 xs-p-t-10 xs-p-l-10 xs-p-b-10"> 
        <h2 class="normal">Login</h2>
      </div>

      <div class="tiles grey p-t-20 p-b-20 text-black">
        <form name="formLogin" id="formLogin" method="POST" action="act_index.php" class="animated fadeIn">    
          <div class="row form-row m-l-20 m-r-20 xs-m-l-10 xs-m-r-10">
            <div class="col-md-6 col-sm-6 ">
              <input name="email" id="email" type="email" class="form-control" placeholder="Email Address" required>
            </div>
            <div class="col-md-6 col-sm-6">
              <input name="password" id="password" type="password"  class="form-control" placeholder="Password" required>
            </div>
          </div>

          <div class="row p-t-10 m-l-20 m-r-20 xs-m-l-10 xs-m-r-10">
            <div class="control-group col-md-10">
              <div class="checkbox checkbox check-success"> <a href="#">Trouble login in?</a>&nbsp;&nbsp;
                <input type="checkbox" id="checkbox1" value="1">
                <label for="checkbox1">Keep me reminded </label>
              </div>
              <button type="submit" class="btn btn-primary btn-cons" id="login_toggle">Login</button>
            </div>
          </div>
        </form>

        <!-- Create Account Button -->
        <div style="margin-top:12px; text-align:center;">
          <button type="button" class="btn btn-success" data-toggle="modal" data-target="#signupModal">
            Create Account
          </button>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Signup Modal (posts to register.php) -->
<div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="signupForm" method="POST" action="register.php">
        <div class="modal-header">
          <h4 class="modal-title" id="signupModalLabel">Create Account</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Full name</label>
            <input type="text" name="fullname" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Email address</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirm" class="form-control" required minlength="6">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Create account</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JS -->
<script src="assets/plugins/jquery-1.8.3.min.js" type="text/javascript"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/plugins/pace/pace.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery-validation/js/jquery.validate.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery-lazyload/jquery.lazyload.min.js" type="text/javascript"></script>
<script src="assets/js/login_v2.js" type="text/javascript"></script>

<!-- Optional client-side validation small script -->
<script>
  // simple password match check before submit
  document.getElementById('signupForm')?.addEventListener('submit', function(e){
    var p = this.password.value, c = this.password_confirm.value;
    if (p !== c) {
      e.preventDefault();
      alert('Password and Confirm Password do not match.');
      return false;
    }
  });
</script>

</body>
</html>

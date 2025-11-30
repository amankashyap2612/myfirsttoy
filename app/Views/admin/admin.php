<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login to Admin Area</title>
<META NAME="robots" CONTENT="noindex,nofollow">
<link rel="shortcut icon" type="image/png" href="<?php echo base_url();?>/assets/imgs/favicon.png" />
<link rel="stylesheet"
  href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet"
  href="<?php echo base_url();?>/assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/dist/css/adminlte.min.css">
</head>

<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
      <div class="card-header text-center">
          <a href="<?php echo base_url();?>" title="Back to home!"><img src="<?php echo base_url();?>/assets/imgs/mft_logo_new.png" alt=""></a>
      </div>
      <div class="card-body">
          <p class="login-box-msg">Sign in to start your session</p>

          <?php if(isset($validation)):?>
          <div class="border border-danger px-2 py-1 mb-2">
              <i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
              <small>
			  <?php if($validation == 'Userid/Email does not exist.' || 'Incorrect password!'){ print_r($validation);}?>
              </small>
          </div>
          <?php endif;?>

          <form name="frmLogin" id="frmLogin" method="post" action="<?php echo base_url();?>/admin/validatelogin">
              <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
              <div class="input-group mb-3">
                  <input type="text" class="form-control" placeholder="Userid/Email" name="userid" id="userid"
                      required autocomplete="off" autofocus>
                  <div class="input-group-append">
                      <div class="input-group-text">
                          <span class="fas fa-envelope"></span>
                      </div>
                  </div>
              </div>
              <div class="input-group mb-3">
                  <input type="password" class="form-control" placeholder="Password" name="password" id="password"
                      required autocomplete="off">
                  <div class="input-group-append">
                      <div class="input-group-text">
                          <span class="fas fa-lock"></span>
                      </div>
                  </div>
              </div>
              <div class="row">
                  <div class="col-8">
                      <div class="icheck-primary">
                          <input type="checkbox" id="remember">
                          <label for="remember">
                              Remember Me
                          </label>
                      </div>
                  </div>
                  <!-- /.col -->
                  <div class="col-4">
                      <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                  </div>
                  <!-- /.col -->
              </div>
          </form>

          <p class="mb-1 pt-2">
              <a href="<?php echo base_url();?>/forgot-password" class="text-danger"><i
                      class="fas fa-question-circle"></i> Forgot password?</a>
          </p>

      </div>
  </div>
</div>


<script src="<?php echo base_url();?>/assets/admin/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/dist/js/adminlte.min.js"></script>
</body>

</html>
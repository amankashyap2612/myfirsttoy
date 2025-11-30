<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<meta name="description" id="description" content="Myfirstoys.com - Register to myfirstoys.com">
<meta name="keywords" id="keywords" content="register,myfirstoys.com">
<link rel="shortcut icon" type="image/png" href="<?php echo base_url();?>/assets/imgs/favicon5.png" />
<link rel="stylesheet" href="<?php echo base_url();?>/assets/css/bootstrap.min.css" type="text/css" media="all" />
<link rel="stylesheet" href="<?php echo base_url();?>/assets/fontawesome/css/all.min.css" type="text/css"
media="all" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
<link rel="stylesheet"
href="<?php echo base_url();?>/assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/dist/css/adminlte.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/css/app-main.css">
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="https://apis.google.com/js/platform.js?onload=onLoadCallback" async defer></script>
<title>Myfirstoys: Account Login</title>
</head>
<body class="hold-transition register-page" style="background:#fff">
<div class="register-box">
<div class="register-logo">
<a href="<?php echo base_url();?>"><img src="<?php echo base_url();?>/assets/imgs/mft_logo_new.png"
alt="My First Toys" title="My First Toys" /></a>
</div>

<div class="mb-4 position-relative">
<div class="globalLoader">
<div></div>
</div>
<!-- login grid -->
<div class="card-body register-card-body grid-login">    
<h5 class="text-left pb-2" style="font-size:20px">
<a href="javascript:void(history.back())" class="text-warning"><i
class="fas fa-chevron-left"></i></a> <strong>Login</strong>
</h5>

<div class="message"></div>
<div class="landinglogin">

<?php if(session()->getFlashdata('msg')):?>
<div class="border border-danger px-2 py-1 mb-2">
<i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
<small><?= session()->getFlashdata('msg') ?></small>
</div>
<?php endif;?>

<form action="<?php echo base_url();?>/login/validatelogin" method="post" name="frmLogin" id="frmLogin">
<input type="hidden" class="txt_csrfname" name="<?= csrf_token();?>" value="<?= csrf_hash();?>" />
<div class="mb-3">
<div class="spl-head">Email ID/Mobile No.</div>
<input type="text" name="userid" id="userid" class="font-14 form-control rounded-0  spl-input"
placeholder="Enter your Email ID or Mobile No." value="" autocomplete="off" required>
</div>
<div class="row">
<div class="col-12">
<input type="submit" style="border-width:5px !important" name="btnlogin" id="btnlogin" class="comm-btn" value="Continue">
</div>
</div>
</form>

<div class="social-auth-links text-center mb-3">

<p>- OR -</p>

<div class="socialicons-login">
<!--<div class="social-login fb-login" onClick="fbLogin();" id="fbLink">-->
<!--<span class="imgspan"><img-->
<!--src="//cdn.fcglcdn.com/brainbees/images/n/login-signup-facebook.png"-->
<!--alt="facebook"></span>-->
<!--<span class="R13_42 fbText">Sign in with Facebook</span>-->
<!--</div>-->


<!--<div id="g_id_onload"
data-client_id="1018927347479-8s0po4vnkgc5r99634guvf4sgt3bomo3.apps.googleusercontent.com"
data-context="signin" data-ux_mode="popup" data-callback="handleCredentialResponse"
data-auto_prompt="false">
</div>-->

<!--<div class="g_id_onload social-login g-login flt_left-resend" data-client_id="1018927347479-8s0po4vnkgc5r99634guvf4sgt3bomo3.apps.googleusercontent.com"
data-context="signin" data-ux_mode="popup" data-callback="Getuserdetails" data-auto_prompt="false">
<span class="imgspan"><img src="//cdn.fcglcdn.com/brainbees/images/n/login-signup-gmail.png" alt="Google"></span>
<span class="R13_42 fbText">GOOGLE</span>
</div>-->



<div id="g_id_onload" data-client_id="1018927347479-8s0po4vnkgc5r99634guvf4sgt3bomo3" data-callback="handleCredentialResponse"></div>
<div class="g_id_signin w-full" data-width="310" data-size="large" data-theme="outline" data-shape="rectangular"  data-logo_alignment="center"></div>

 
</div>

</div>

<p class="mb-0 text-center">
<a href="<?php echo base_url();?>/useraccount/register?acn=continue"
class="font-14 text-center text-primary"><strong>New to Myfirstoys? Register Here</strong></span></a>
</p>
<hr class="myhr">
<div class="col-12 pt-2">
<p align="center"><small>By continuing, you agree to myfirstoys's <a href="<?php echo base_url();?>/terms-of-uses" class="text-primary" target="_blank">Terms of Uses</a> and <a href="<?php echo base_url();?>/privacy-policy" class="text-primary" target="_blank">Privacy Notice</a>.</small></p>
</div>      
</div>

<div class="loginwithotp keep-hidden">

<?php if(!empty($otperror)){echo "<div class='mb-2 border border-danger text-danger p-2'><small><strong>$otperror</strong></small></div>";}?>

<form action="<?php echo base_url();?>/login/loginwithotp" method="post" name="loginwithotp" id="loginwithotp">
<div class="p-2 bg-light border-warning border mb-3">
<p><small>We've sent an OTP on your registered Mobile No. and Email ID. Please enter it below to verify your account.</small></p>
</div>

<div class="row number-rows">
<div class="col-2">
<input type="text" class="form-control spl-input text-center tabable" onKeyUp="validateotp(this.id)" maxlength="1" name="otp[1]" id="otp1" required>
</div>
<div class="col-2">
<input type="text" class="form-control spl-input text-center tabable" onKeyUp="validateotp(this.id)" maxlength="1" name="otp[2]" id="otp2" required>
</div>
<div class="col-2">
<input type="text" class="form-control spl-input text-center tabable" onKeyUp="validateotp(this.id)" maxlength="1" name="otp[3]" id="otp3" required>
</div>
<div class="col-2">
<input type="text" class="form-control spl-input text-center tabable" onKeyUp="validateotp(this.id)" maxlength="1" name="otp[4]" id="otp4" required>
</div>
<div class="col-2">
<input type="text" class="form-control spl-input text-center tabable" onKeyUp="validateotp(this.id)" maxlength="1" name="otp[5]" id="otp5" required>
</div>
<div class="col-2">
<input type="text" class="form-control spl-input text-center tabable" onKeyUp="validateotp(this.id)" maxlength="1" name="otp[6]" id="otp6" required>
</div>

<div class="col-12 text-right py-2 resendOTP"><a href="javascript:void(0)" onClick="resendOTP('login');" class="text-primary">Resend OTP</a></div>

<div class="col-12 pt-2">
<input type="submit" value="SUBMIT" class="comm-btn" name="btn_otplogin" id="btn_otplogin">
<input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
</div>

<div class="col-12 py-2 text-center">
<p>- OR -</p>
</div>
<div class="col-12 Py-2 text-center">
<p align="center"><a href="javascript:void(0)" onClick="dowithpass();" class="text-danger"><strong>LOGIN WITH PASSWORD</strong></a></p>
</div>
</div>

</form>
<form id="notps" name="notps" method="post">
<input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
</form>

</div>

<div class="loginwithpassword keep-hidden">

<form method="post" name="loginwithpass" id="loginwithpass">
<div class="row">
<div class="col-12 pt-2">
<div class="mb-3 position-relative">
<div class="spl-head">Enter Password</div>
<input type="password" name="password" id="password" class="font-14 form-control rounded-0  spl-input" placeholder="Password" autocomplete="off"
required>
<i class="far fa-eye-slash toggle-password" style="z-index:9" id="viewtext" onClick="togglepassword('password',this.id);"></i>
<div class="text-right pt-1"><a href="javascript:void(0)" class="text-primary" onClick="getnewpass()"><strong>Forgot password?</strong></a></div>
</div>
</div>
<div class="col-12 pt-2">
<input type="submit" name="btn_logwithpass" id="btn_logwithpass" value="SUBMIT" class="comm-btn mt-0">
<input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
</div>
</div>
</form>

</div>
</div>
<!-- login grid end -->

<!-- password grid -->
<div class="card-body register-card-body grid-password keep-hidden">
<h5 class="text-left pb-2" style="font-size:20px">
<a href="<?php echo base_url();?>/useraccount/login" class="text-warning"><i
class="fas fa-chevron-left"></i></a> <strong>Password assistance</strong>
</h5>

<div class="messagep"></div>
<div class="landinglogin">

<div class="retrievepassword">
<p><small>Enter your registered email id associated with your myfirstoys account to get a new password on your email id</small></p>
<form method="post" name="retrievepass" id="retrievepass">
<div class="row">
<div class="col-12 pt-2">
<div class="mb-3 position-relative">
<div class="spl-head pb-2">Enter Email ID</div>
<input type="email" name="userid" id="userid" class="font-14 form-control rounded-0  spl-input" placeholder="mobile no./email id" autocomplete="off"
required>
</div>
</div>
<div class="col-12 pt-2">
<input type="submit" name="btn_retrievepass" id="btn_retrievepass" value="Get reset password link" class="comm-btn mt-0">
<input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
</div>
</div>
</form>
</div>
</div>
</div>
<!-- password grid end -->

</div>
</div>



<script type="text/javascript">
var baseURL = '<?php echo base_url();?>';
</script>
<script src="//connect.facebook.net/pl_PL/all.js" async defer crossorigin="anonymous"></script>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="<?php echo base_url();?>/assets/admin/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>/assets/js/socialAuth.js?v=1.0.1"></script>
<script src="<?php echo base_url();?>/assets/admin/custom-js.js"></script>
<script src="<?php echo base_url();?>/assets/js/users.js?v=1.0.0"></script>
<script src="<?php echo base_url();?>/assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/dist/js/adminlte.min.js"></script>
</body>

</html>
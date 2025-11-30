<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<meta name="description" id="description" content="Myfirstoys.com - Register to myfirstoys.com">
<meta name="keywords" id="keywords" content="register,myfirstoys.com">
<link rel="shortcut icon" type="image/png" href="<?php echo base_url();?>/assets/imgs/favicon5.png"/>
<link href="<?php echo base_url();?>/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/fontawesome/css/all.min.css" rel="stylesheet" type="text/css" media="all"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/dist/css/adminlte.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>/assets/css/app-main.css">
<style>.errors ul{ margin:0}</style>
<title>Myfirstoys: Register</title>
</head>
<body class="hold-transition register-page" style="background:#fff">
<div class="register-box">
  <div class="register-logo">  
    <a href="<?php echo base_url();?>"><img src="<?php echo base_url();?>/assets/imgs/mft_logo_new.png" alt="My First Toys" title="My First Toys" /></a>    
  </div>

  <div class="mb-4">
    <div class="card-body register-card-body">
      <h5 class="text-left pb-2" style="font-size:20px">
      <a href="javascript:void(history.back())" class="text-warning"><i class="fas fa-chevron-left"></i></a> <strong>Register</strong></h5>
      
	  <?php
      if(isset($_GET['slogtype'])){
		  echo '<div class="mb-2 bg-warning p-2"><small>Please fill the all fields and continue!</small></div>';
	  }
	  ?>
	  
	  <?php if(isset($validation)):?>
      <div class="border border-danger px-2 py-1 mb-2">
      <i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
	  <small><?php echo $validation->listErrors(); ?></small>
      </div>      
      <?php endif;?> 
       
       <?php if(isset($_GET['acn']) && $_GET['acn']=='continue'){?>   
                
      <form action="<?php echo base_url(); ?>/useraccount/register/continues?acn=continue" method="post">       
        <div class="mb-3">
        <div class="spl-head">Full name</div>
          <input type="text" name="user_firstname" id="user_firstname" class="form-control rounded-0 spl-input" placeholder="First name" value="<?= set_value('user_firstname'); if(isset($_GET['ufname'])){ echo $_GET['ufname']; }?>" autocomplete="off" required>          
        </div>
        
        <div class="mb-3">
        <div class="spl-head">Mobile Number</div>
        <div class="row">
        <div class="col-4 col-sm-2">
        <input type="text" maxlength="5" name="user_country_code" id="user_country_code" class="form-control rounded-0 spl-input text-center" value="<?php if(!empty(set_value('user_country_code'))){ echo set_value('user_country_code');}else{echo '+91';}?>" autocomplete="off" required>
        </div>
        <div class="col-8 col-sm-10">
          <input type="text" maxlength="10" minlength="10" name="contact" id="contact" class="form-control rounded-0 spl-input" placeholder="Mobile No." value="<?= set_value('contact') ?>" autocomplete="off" required>          
        </div>
        </div>
        <small>OTP will be sent on this Mobile No. for verification.</small>
        </div> 
               
        <div class="mb-3">
        <div class="spl-head">Email ID</div>
          <input type="email" name="email" id="email" class="form-control rounded-0 spl-input" placeholder="Email" value="<?= set_value('email'); if(isset($_GET['uemail'])){ echo $_GET['uemail']; }?>" autocomplete="off" required>          
        </div>
        
        <div class="mb-2 position-relative">
        <div class="spl-head">Password</div>
          <input type="password" name="password" id="password" class="form-control rounded-0 spl-input" placeholder="Password" autocomplete="off" value="<?= set_value('password') ?>" required>
          <i class="far fa-eye-slash toggle-password" style="z-index:2;top:10px" id="viewtext" onClick="togglepassword('password',this.id);"></i>          
        <small>Create a strong password, minimum 8 characters</small>
        </div>        
        
        <div class="row">
          <div class="col-12">
          <?php $session = session();?>
          <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
          <input type="hidden" name="social_type" id="social_type" value="<?php if(isset($_GET['slogtype'])){ echo $_GET['slogtype'];}; if($session->get('social_type') !=='' ){ echo $session->get('social_type');}?>">
          <input type="hidden" name="social_id" id="social_id" value="<?php if(isset($_GET['solid'])){ echo $_GET['solid'];}; if($session->get('social_id')!==''){ echo $session->get('social_id');}?>">
          <button type="submit" class="comm-btn">Continue</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
      
      <?php }; if(isset($_GET['acn']) && $_GET['acn']=='confirm'){?> 
      
      <?php if(!empty($otperror)){echo "<div class='mb-2 border border-danger text-danger p-2'><small><strong>$otperror</strong></small></div>";}?>
      
      <form action="<?php echo base_url(); ?>/useraccount/register/verify-account?acn=confirm" method="post"> 
      <div class="pt-4 pb-2">
      <p><small>We've sent an OTP on your Mobile No. Please enter it below to complete the verification.</small></p>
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
      
      <div class="col-12 text-right py-2"><a href="javascript:void();" onClick="resendOTP('register');" class="text-primary">Resend OTP</a></div>
      
      <div class="col-12 pt-2">
      <input type="submit" name="submit" value="SUBMIT" class="comm-btn">
      <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"/>
      </div>
      <div class="col-12 pt-2">
      <p align="center"><small>By continuing, you agree to myfirstoys's <a href="#" class="text-primary" target="_blank">Terms of Uses</a> and <a href="#" class="text-primary" target="_blank">Privacy Notice</a>.</small></p>
       <p><small>Already have an account? <a href="<?php echo base_url();?>/useraccount/login" class="text-primary">Sign in</a></small></p>
      </div>
      
      </div>
      
      </form>
      
      <?php };?>
      
    </div>
  </div>
</div>

<script src="<?php echo base_url();?>/assets/admin/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>/assets/js/users.js"></script>
<script src="<?php echo base_url();?>/assets/admin/custom-js.js"></script>
<script src="<?php echo base_url();?>/assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/dist/js/adminlte.min.js"></script>

</body>
</html>
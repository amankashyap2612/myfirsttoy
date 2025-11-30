<?php $session = session();?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0"><i class="nav-icon fas fa-user"></i> Profile settings</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Profile settings..</li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->

<section class="content">
<div class="container-fluid">
<div class="row">

<div class="col-md-3">
<div class="card card-primary card-outline">
<div class="card-body box-profile">
<div class="text-center mb-2">
<form method="post" id="upload_image_form" action="<? echo base_url(); ?>/admin/profile-upload" enctype="multipart/form-data">
<div class="text-center mb-2 d-grid">
<?php 
    if(!empty($admindata['user_profile_pic'])){
    	echo '<img src="'.base_url().'/uploads/users/admin/'.$admindata['user_profile_pic'].'" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle" style="width:100px; height:100px;">';
    }else{
       echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle">';
    }
?>

</div>
<p align="center">Profile picture</p>
<input type="file" name="profile_pic" id="profile_pic" class="d-none">
<button type="button" onclick="$('#profile_pic').trigger('click'); return true;" class="btn btn-primary btn-block btn-sm"><b>Change Picture</b></button>
</div>
</div>
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="upload_dir" value="admin">
<input type="hidden" name="admin_id" value="<? echo $user['admin_id']; ?>">
<!--<button type="submit" class="mt-3 btn btn-primary btn-block btn-sm "><b>Upload Picture</b></button>-->
</div>
</form>

<p class="text-center text-danger"><small>Last Update: 
<?php 
$date=date_create($admindata['last_updated']);
echo  date_format($date,"d M Y H:i A");
?></small></p>

</div>           

<div class="col-md-9">
<form name="adminfrm" id="adminfrm" method="post" action="<?php echo base_url().'/admin/admins?action=edit-user&uid='.$admindata['admin_id']; ?>" class="form-horizontal">

  <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
  <input type="hidden" name="user_profile_pic" id="user_profile_pic">
  
  <div class="card card-success card-outline">
  <div class="card-header p-2">
  <ul class="nav nav-pills">
  <li class="nav-item"><a class="active" href="#settings" data-toggle="tab"><strong><i class="fas fa-user-cog text-success"></i> General Settings</strong></a></li>
  </ul>
  </div>
  <div class="card-body">
  <div class="tab-content">
  <div class="active tab-pane" id="settings">  
  
  <div class="form-group row">
  <label for="user_id" class="col-sm-3 col-form-label">User ID</label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="user_id" id="user_id" placeholder="userid" value="<?=$admindata['user_id'];?>" readonly>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_name" class="col-sm-3 col-form-label">Name</label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="user_name" id="user_name" placeholder="Name" value="<?=$admindata['user_name'];?>" required>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_email" class="col-sm-3 col-form-label">Email</label>
  <div class="col-sm-9">
  <input type="email" class="form-control" name="user_email" id="user_email" placeholder="Email" value="<?=$admindata['user_email'];?>" required>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_contact" class="col-sm-3 col-form-label">Contact No.</label>
  <div class="col-sm-9">
  <input type="number" class="form-control" name="user_contact" id="user_contact" placeholder="Contact" value="<?=$admindata['user_contact'];?>" required>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_role" class="col-sm-3 col-form-label">Role</label>
  <div class="col-sm-9">
  <select class="form-control" name="user_role" id="user_role" placeholder="Role" disabled>
  <option value="1" selected>Super Admin</option>
  <option value="2">Admin</option>
  <option value="3">Store Manager</option>
  </select>
  </div>
  </div>
  

  </div>
  </div>
  
  </div>
  </div>
  
  <div class="card card-danger card-outline">
  <div class="card-header p-2">
  <ul class="nav nav-pills">
  <li class="nav-item"><a class="active" href="#settings" data-toggle="tab"><strong><i class="fas fa-lock text-danger"></i> Change password</strong></a></li>
  </ul>
  </div>
  <div class="card-body">
  <div class="tab-content">
  <div class="active tab-pane" id="settings">
  
  <div class="form-group row">
  <label for="current_password" class="col-sm-3 col-form-label">Current password</label>
  <div class="col-sm-9">
  <input type="password" class="form-control" name="current_password" id="current_password" placeholder="current password">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="new_password" class="col-sm-3 col-form-label">New password</label>
  <div class="col-sm-9 position-relative">
  <input type="password" class="form-control" name="new_password" id="new_password" placeholder="new password">
  <i class="far fa-eye-slash toggle-password" id="viewtext" onClick="togglepassword('new_password',this.id);"></i>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="confirn_new_password" class="col-sm-3 col-form-label">Confirm new password</label>
  <div class="col-sm-9 position-relative">
  <input type="password" class="form-control" name="confirn_new_password" id="confirn_new_password" placeholder="confirn password">
  <i class="far fa-eye-slash toggle-password" id="viewtext1" onClick="togglepassword('confirn_new_password',this.id);"></i>
  </div>
  </div>  
  
  </div>  
  </div>
  
  </div>
  </div>
  
  <div class="form-group row pb-4">
  <div class="offset-sm-9 col-sm-3">
      <input type="hidden" name="page_type" value="profile_page">
      <input type="hidden" name="uid" value="<?= $admindata['admin_id']; ?>">
      <input type="hidden" name="submit" value="Update user">
  <button type="submit" class="btn btn-success btn-block">Update settings</button>
  </div>
  </div>
</form>
</div>

</div>
</div>
</section>


<!-- page content end -->
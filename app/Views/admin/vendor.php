<?php 
$session = session();
?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Vendors</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Vendors</li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->
<?php if($viewtype == 'vendor-list'){?>



<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 mb-2">
<a href="<?php echo base_url();?>/admin/vendor?pm=vendor&action=add-new" class="btn btn-primary btn-block rounded-0"><i class="fas fa-user-plus"></i> Add New</a>
</div>
<div class="col-md-12">
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong>Vendor List</strong></h3>
</div>
<div class="card-body p-0">
<?php echo $message; ?>
<div class="table-responsive">
<table class="table table-sm">
<thead>
<tr>
<th>PP</th>
<th>Name</th>
<th>Register Date</th>
<th>Last Login</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
if($users){ 
foreach($users as $user):
?>
<tr>
<td>
<div class="image">
<?php if(!empty($user['user_profile_pic'])){
	echo '<img src="'.base_url().'/uploads/users/vendor/'.$user['user_profile_pic'].'" class="img-circle elevation-2" style="width:35px; height:35px" alt=""'.$user['vendor_name'].'"">';
}else{
	echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" class="img-circle elevation-2" style="width:35px; height:35px" alt=""'.$user['vendor_name'].'"">';
}?>
</div></td>
<td><?=$user['vendor_name'];?></td>
<td>
<?php if(!empty($user['date_created'])){ 
$date=date_create($user['date_created']);
echo date_format($date,"d M Y h:i A");
}else{ echo '---';}?>
</td>
<td>
<?php if(!empty($user['last_login'])){ 
$date=date_create($user['last_login']);
echo date_format($date,"d M Y h:i A");
}else{ echo '---';}?>
</td>
<td align="center" width="80">
<?php if($user['active_status']==1){ 
    echo '<i class="fas fa-user-check text-success mt-3"></i>';
}else{
	echo '<i class="fas fa-user-times text-danger mt-3"></i>';
}?>
</td>
<td width="130">
<a href="<?php echo base_url();?>/admin/vendor?pm=vendor&action=edit-user&uid=<?=$user['vendor_id'];?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-edit"></i></a>
<a href="<?php echo base_url();?>/admin/vendor?pm=vendor&do=trash-user&uid=<?=$user['vendor_id'];?>" class="btn btn-app float-right m-1 p-2 admin-icon-button" onClick="return confirm('Delete selected user?')"><i class="fas fa-trash text-danger"></i></a>
</td>
</tr>

<?php
endforeach;
}else{
	
echo '<tr><td colspan="6" class="text-info text-center p-4"> <i class="fas fa-info-circle text-danger"></i> No records! </td></tr>';	
	
}?>

</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
</section>


<?php 
};
if($viewtype == 'add-new' || $viewtype == 'edit-user'){
if($viewtype == 'edit-user'){

  $vendor_uid = $user['vendor_uid'];
  $user_profile_pic = $user['user_profile_pic'];
  $vendor_name = $user['vendor_name'];
  $vendor_email = $user['vendor_email'];
  $vendor_contact = $user['vendor_contact'];
  $vendor_alt_contact = $user['vendor_alt_contact'];
  $active_status = $user['active_status'];
  $uid = $user['vendor_id'];
	
}else{
	
  $vendor_uid='';
  $user_profile_pic='';
  $vendor_name='';
  $vendor_email='';
  $vendor_contact='';
  $vendor_alt_contact='';
  $active_status=1;
  $uid='';

}
?>

<section class="content">
<div class="container-fluid">
<div class="row">

<div class="col-md-3">
<div class="card card-primary card-outline">
<div class="card-body box-profile">
<form method="post" id="upload_image_form" enctype="multipart/form-data">
<div class="text-center mb-2 d-grid">
<?php 
if(!empty($user_profile_pic)){
	echo '<img src="'.base_url().'/uploads/users/vendor/'.$user_profile_pic.'" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle">';
}else{
   echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle">';
}
?>
</div>
<p align="center">Profile picture</p>
<input type="file" name="file" id="file" class="d-none" onchange="onFileUpload(this);" accept="image/*">
<button type="button" onclick="$('#file').trigger('click'); return true;" class="btn btn-primary btn-block btn-sm uploadBtn"><b>Add Picture</b></button>
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="upload_dir" value="vendor">
</div>
</form>
<div id="alertMessage" class="callout callout-success rounded-0 py-2" style="display: none">
<span id="alertMsg"></span>
</div>
</div>
</div>           

<div class="col-md-9">

<?php if(!empty($message)){echo $message;}?>

<form name="adminfrm" id="adminfrm" method="post" action="<?php if(empty($uid)){echo base_url().'/admin/vendor?pm=vendor&action=add-new';}else{echo base_url().'/admin/vendor?pm=vendor&action=edit-user&uid='.$uid;}?>" class="form-horizontal">
  <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
  <input type="hidden" name="user_profile_pic" id="user_profile_pic" value="<?=$user_profile_pic;?>">
  
  <div class="card card-success card-outline">
  <div class="card-header p-2">
  <ul class="nav nav-pills">
  <li class="nav-item"><a class="active" href="#settings" data-toggle="tab">
  <?php if(!empty($uid)){echo '<strong><i class="fas fa-user-edit text-info"></i> Edit vendor details</strong>';}else{echo '<strong><i class="fas fa-user-plus text-primary"></i> Add new vendor</strong>';}?>
  </a></li>
  </ul>
  </div>
  <div class="card-body">
  <div class="tab-content">
  <div class="active tab-pane" id="settings">  
  
  <div class="form-group row">
  <label for="vendor_uid" class="col-sm-3 col-form-label">User ID<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="vendor_uid" id="vendor_uid" placeholder="userid" readonly value="<?=$vendor_uid;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="vendor_name" class="col-sm-3 col-form-label">Name<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="vendor_name" id="vendor_name" placeholder="Name" required value="<?=$vendor_name;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="vendor_email" class="col-sm-3 col-form-label">Email<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="email" class="form-control" name="vendor_email" id="vendor_email" placeholder="Email" required value="<?=$vendor_email;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="vendor_contact" class="col-sm-3 col-form-label">Contact No.<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="number" class="form-control" name="vendor_contact" id="vendor_contact" placeholder="Contact" required value="<?=$vendor_contact;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="vendor_alt_contact" class="col-sm-3 col-form-label">Alternate Contact</label>
  <div class="col-sm-9">
  <input type="number" class="form-control" name="vendor_alt_contact" id="vendor_alt_contact" placeholder="Alt. Contact" value="<?=$vendor_alt_contact;?>">
  </div>
  </div> 
  
  
  <div class="form-group row">
  <label for="vendor_pass" class="col-sm-3 col-form-label">Password<span class="text-danger">*</span></label>
  <div class="col-sm-9 position-relative">
  <input type="password" class="form-control" name="vendor_pass" id="vendor_pass" placeholder="password" <?php if(empty($uid)){echo 'required';}?>>
  <i class="far fa-eye-slash toggle-password" id="viewtext" onClick="togglepassword('vendor_pass',this.id);"></i>
  </div>
  </div>  
  
  <div class="form-group row">
  <label for="active_status" class="col-sm-3 col-form-label">Active Status</label>
  <div class="col-sm-9">
  <span class="px-1 bg-dark">
  <input type="checkbox" id="active_status" name="active_status" placeholder="status" value="1" <?php if($active_status==1){echo 'checked';}?>>
  </span>
  </div>
  </div>  

  </div>
  </div>
  
  </div>
  </div>  
  
  <div class="form-group row pb-4">
  <div class="text-right col-sm-12">
  <button type="button" class="btn btn-info" onClick="javascript:void(history.back());">Cancel</button>
  
  <?php
  if(!empty($uid)){
	  echo '<input type="submit" name="submit" class="btn btn-warning px-5" value="Update user">
	  <input type="hidden" name="uid" value="'.$uid.'">';
  }else{
	  echo '<input type="submit" name="submit" class="btn btn-success px-5" value="Create user">';
  }
  ?>
  </div>
  </div>
</form>
</div>

</div>
</div>
</section>

<!-- page content end -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
function onFileUpload(input, id) {
  id = id || '#ajaxImgUpload';
  if (input.files && input.files[0]) {
	  var reader = new FileReader();
	  reader.onload = function (e) {
		  $(id).attr('src', e.target.result).width(200)
	  };
	  reader.readAsDataURL(input.files[0]);
	  $('#upload_image_form').submit();
  }
}
$(document).ready(function () {
  $('#upload_image_form').on('submit', function (e) {
	  $('.uploadBtn').html('Uploading ...');
	  $('.uploadBtn').prop('Disabled');
	  e.preventDefault();
	  if ($('#file').val() == '') {
		  alert("Choose File");
		  $('.uploadBtn').html('Upload');
		  $('.uploadBtn').prop('enabled');
		  document.getElementById("upload_image_form").reset();
	  } else {
		  $.ajax({
			  url: "<?php echo base_url(); ?>/admin/profile-upload",
			  method: "POST",
			  data: new FormData(this),
			  processData: false,
			  contentType: false,
			  cache: false,
			  dataType: "json",
			  success: function (res) {
				  console.log(res.data);
				  $('.txt_csrf').val(res.csrf_token);
				  $('.txt_csrf').attr("name", res.csrf_name);
				  if (res.success == true) {
					  $('#ajaxImgUpload').attr('src', '<?php echo base_url();?>/uploads/users/vendor/'+res.data);
					  $('#user_profile_pic').val(res.data);
					  $('#alertMsg').html(res.msg);
					  $('#alertMessage').show();
				  } else if (res.success == false) {
					  $('#alertMsg').html(res.msg);
					  $('#alertMessage').show();
				  }
				  setTimeout(function () {
					  $('#alertMsg').html('');
					  $('#alertMessage').hide();
				  }, 4000);
				  $('.uploadBtn').html('Add Picture');
				  $('.uploadBtn').prop('Enabled');
				  document.getElementById("upload_image_form").reset();
			  }
		  });
	  }
  });
});
</script>

<?php };?>
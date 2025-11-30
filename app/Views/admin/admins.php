<?php $session = session();?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Admin Users</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Admin users</li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->
<?php if($viewtype == 'admin-list'){?>



<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 mb-2">
<a href="<?php echo base_url();?>/admin/admins?pm=users&action=add-new" class="btn btn-primary btn-block rounded-0"><i class="fas fa-user-plus"></i> Add New</a>
</div>
<div class="col-md-12">
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong>Admin List</strong></h3>
</div>
<div class="card-body p-0">
<?php echo $message; ?>

<div class="table-responsive">
<table class="table table-sm">
<thead>
<tr>
<th>PP</th>
<th>Name</th>
<th>Role</th>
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
	echo '<img src="'.base_url().'/uploads/users/admin/'.$user['user_profile_pic'].'" class="img-circle elevation-2" style="width:35px; height:35px" alt=""'.$user['user_name'].'"">';
}else{
	echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" class="img-circle elevation-2" style="width:35px; height:35px" alt=""'.$user['user_name'].'"">';
}?>
</div></td>
<td><?=$user['user_name'];?></td>
<td>
<?php
if($user['user_role']==1){echo 'Super Admin';}
elseif($user['user_role']==2){echo 'Admin';}
elseif($user['user_role']==3){echo 'Store Manager';}
?></td>
<td>
<?php 
if(!empty($user['last_login'])){ 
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
<td width="180">
<a href="<?php echo base_url();?>/admin/admins?pm=users&action=edit-user&uid=<?=$user['admin_id'];?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-edit"></i></a>
<a href="<?php echo base_url();?>/admin/admins?pm=users&action=view-user&uid=<?=$user['admin_id'];?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-eye"></i></a>
<a href="<?php echo base_url();?>/admin/admins?pm=users&do=trash-user&uid=<?=$user['admin_id'];?>" class="btn btn-app float-right m-1 p-2 admin-icon-button <?php if($user['user_role']==1){echo 'disabled';}?>" onClick="return confirm('Delete selected user?')"><i class="fas fa-trash text-danger"></i></a>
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

  $user_id = $user['user_id'];
  $user_profile_pic = $user['user_profile_pic'];
  $user_name = $user['user_name'];
  $user_email = $user['user_email'];
  $user_contact = $user['user_contact'];
  $user_role = $user['user_role'];
  $active_status = $user['active_status'];
  $uid = $user['admin_id'];
	
}else{
	
  $user_id='';
  $user_profile_pic='';
  $user_name='';
  $user_email='';
  $user_contact='';
  $user_role='';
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
<form method="post" id="upload_image_form" action="<? echo base_url(); ?>/admin/profile-upload" enctype="multipart/form-data">
<div class="text-center mb-2 d-grid">
<?php 
if(!empty($user_profile_pic)){
	echo '<img src="'.base_url().'/uploads/users/admin/'.$user_profile_pic.'" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle">';
}else{
   echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle">';
}
?>
</div>
<p align="center">Profile picture</p>
<input type="file" name="file" id="file" class="d-none" onchange="onFileUpload(this);" accept="image/*">
<button type="button" onclick="$('#file').trigger('click'); return true;" class="btn btn-primary btn-block btn-sm uploadBtn"><b>Add Picture</b></button>


<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="upload_dir" value="admin">
<input type="hidden" name="admin_id" value="<? echo $user['admin_id']; ?>">
<!--<button type="submit" class="mt-3 btn btn-primary btn-block btn-sm "><b>Upload Picture</b></button>-->
</div>
</form>
<div id="alertMessage" class="callout callout-success rounded-0 py-2" style="display: none">
<span id="alertMsg"></span>
</div>
</div>
</div>           

<div class="col-md-9">

<?php if(!empty($message)){echo $message;}?>

<form name="adminfrm" id="adminfrm" method="post" action="<?php if(empty($uid)){echo base_url().'/admin/admins?pm=users&action=add-new';}else{echo base_url().'/admin/admins?action=edit-user&uid='.$uid;}?>" class="form-horizontal">
  <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
  <input type="hidden" name="user_profile_pic" id="user_profile_pic" value="<?=$user_profile_pic;?>">
  
  <div class="card card-success card-outline">
  <div class="card-header p-2">
  <ul class="nav nav-pills">
  <li class="nav-item"><a class="active" href="#settings" data-toggle="tab">
  <?php if(!empty($uid)){echo '<strong><i class="fas fa-user-edit text-info"></i> Edit user details</strong>';}else{echo '<strong><i class="fas fa-user-plus text-primary"></i> Add new admin</strong>';}?>
  </a></li>
  </ul>
  </div>
  <div class="card-body">
  <div class="tab-content">
  <div class="active tab-pane" id="settings">  
  
  <div class="form-group row">
  <label for="user_id" class="col-sm-3 col-form-label">User ID<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="user_id" id="user_id" placeholder="userid" readonly value="<?=$user_id;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_name" class="col-sm-3 col-form-label">Name<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="user_name" id="user_name" placeholder="Name" required value="<?=$user_name;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_email" class="col-sm-3 col-form-label">Email<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="email" class="form-control" name="user_email" id="user_email" placeholder="Email" required value="<?=$user_email;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_contact" class="col-sm-3 col-form-label">Contact No.<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="number" class="form-control" name="user_contact" id="user_contact" placeholder="Contact" required value="<?=$user_contact;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_role" class="col-sm-3 col-form-label">Role<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <select class="form-control" name="user_role" id="user_role" placeholder="Role" required>
  <option value="" selected>Select admin role</option>
  <?php if($session->get('user_role') == 1){ ?>
  <option value="1" <?php if($user_role==1){echo 'selected';}?>>Super Admin</option>
  <?php };?>
  <option value="2" <?php if($user_role==2){echo 'selected';}?>>Admin</option>
  <option value="3" <?php if($user_role==3){echo 'selected';}?>>Store Manager</option>
  </select>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="user_pass" class="col-sm-3 col-form-label">Password<span class="text-danger">*</span></label>
  <div class="col-sm-9 position-relative">
  <input type="password" class="form-control" name="user_pass" id="user_pass" placeholder="password" <?php if(empty($uid)){echo 'required';}?>>
  <i class="far fa-eye-slash toggle-password" id="viewtext" onClick="togglepassword('user_pass',this.id);"></i>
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
// $(document).ready(function () {
//   $('#upload_image_form').on('submit', function (e) {
// 	  $('.uploadBtn').html('Uploading ...');
// 	  $('.uploadBtn').prop('Disabled');
// 	  e.preventDefault();
// 	  if ($('#file').val() == '') {
// 		  alert("Choose File");
// 		  $('.uploadBtn').html('Upload');
// 		  $('.uploadBtn').prop('enabled');
// 		  document.getElementById("upload_image_form").reset();
// 	  } else {
// 		  $.ajax({
// 			  url: "<?php echo base_url(); ?>/admin/profile-upload",
// 			  method: "POST",
// 			  data: new FormData(this),
// 			  processData: false,
// 			  contentType: false,
// 			  cache: false,
// 			  dataType: "json",
// 			  success: function (res) {
// 				  console.log(res.data);
// 				  $('.txt_csrf').val(res.csrf_token);
// 				  $('.txt_csrf').attr("name", res.csrf_name);
// 				  if (res.success == true) {
// 					  $('#ajaxImgUpload').attr('src', '<?php echo base_url();?>/uploads/users/admin/'+res.data);
// 					  $('#user_profile_pic').val(res.data);
// 					  $('#alertMsg').html(res.msg);
// 					  $('#alertMessage').show();
// 				  } else if (res.success == false) {
// 					  $('#alertMsg').html(res.msg);
// 					  $('#alertMessage').show();
// 				  }
// 				  setTimeout(function () {
// 					  $('#alertMsg').html('');
// 					  $('#alertMessage').hide();
// 				  }, 4000);
// 				  $('.uploadBtn').html('Add Picture');
// 				  $('.uploadBtn').prop('Enabled');
// 				  document.getElementById("upload_image_form").reset();
// 			  }
// 		  });
// 	  }
//   });
// });
// </script>

<?php };?>


<?php
    if($viewtype == 'view-user')
    {
     $user_id = $user['user_id'];
     $user_profile_pic = $user['user_profile_pic'];
     $user_name = $user['user_name'];
     $user_email = $user['user_email'];
     $user_contact = $user['user_contact'];
     $user_role = $user['user_role'];
     $active_status = $user['active_status'];
     $uid = $user['admin_id'];
    
    ?>
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                
                              
                
                    <div class="col-md-6">
                
                        <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Basic Details</strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">
                                    <div class="active tab-pane" id="settings"> 
                                    
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr class="">
                                                    <td scope="row">User Type</td>
                                                    <td>Admin</td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">User ID</td>
                                                    <td><? echo $user_id?$user_id:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Name</td>
                                                    
                                                    <td><? echo $user_name?$user_name:'--';?></td>
                                                </tr>
                                               
                                                <tr class="">
                                                    <td scope="row">Email</td>
                                                    <td><? echo $user_email?$user_email:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Contact</td>
                                                    <td><? echo $user_contact?$user_contact:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Role</td>
                                                    <td><? echo $user_role?$user_role:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Status</td>
                                                    <td><? echo $active_status == '1'?'Active':'Inactive';?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
               
                    </div>
                    <div class="col-md-3">
                        <div class="card card-primary card-outline">
                            <div class="card-body ">
                               <?php if(!empty($user_profile_pic)){
                            	echo '<img src="'.base_url().'/uploads/users/admin/'.$user_profile_pic.'" class="" width="200px" height="200px" style="border-radius:200px;">';
                            }else{
                               echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" class="" width="200px" height="200px" style="border-radius:200px;">';
                            }?>
                            </div> 
                    </div>
                    
                
                </div>
            </div>
        </section>
   <?php }
?>
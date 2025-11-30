<?php 
$session = session();


?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Customers</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Customers</li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->
<?php if($viewtype == 'customer-list'){?>


<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 mb-2">
<a href="<?php echo base_url();?>/admin/customers?pm=users&action=add-new" class="btn btn-primary btn-block rounded-0"><i class="fas fa-user-plus"></i> Add New</a>
</div>
<div class="col-md-12">
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong>Customers List</strong></h3>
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
	echo '<img src="'.base_url().'/uploads/users/customer/'.$user['user_profile_pic'].'" class="img-circle elevation-2" style="width:35px; height:35px" alt=""'.$user['user_firstname'].'"">';
}else{
	echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" class="img-circle elevation-2" style="width:35px; height:35px" alt=""'.$user['user_firstname'].'"">';
}?>
</div></td>
<td><?=$user['user_firstname'];?></td>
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
<td width="180">
<a href="<?php echo base_url();?>/admin/customers?pm=users&action=edit-user&uid=<?=$user['user_id'];?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-edit"></i></a>
<a href="<?php echo base_url();?>/admin/customers?pm=users&action=view-user&uid=<?=$user['user_id'];?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-eye"></i></a>
<a href="<?php echo base_url();?>/admin/customers?pm=users&do=trash-user&uid=<?=$user['user_id'];?>" class="btn btn-app float-right m-1 p-2 admin-icon-button" onClick="return confirm('Delete selected user?')"><i class="fas fa-trash text-danger"></i></a>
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
  $userid = $user['userid'];
  $user_firstname = $user['user_firstname'];
  $user_lastname = $user['user_lastname'];
  $user_nickname = $user['user_nickname'];
  $user_profile_pic = $user['user_profile_pic'];
  $user_country_code = $user['user_country_code'];
  $user_email = $user['user_email'];
  $user_contact = $user['user_contact'];
  $user_alt_contact = $user['user_alt_contact'];
  $date_created = $user['date_created'];
  $active_status = $user['active_status'];
  $uid = $user['user_id'];
	
}else{
	
  $user_id = '';
  $userid = '';
  $user_firstname = '';
  $user_lastname = '';
  $user_nickname = '';
  $user_profile_pic = '';
  $user_country_code = '';
  $user_email = '';
  $user_contact = '';
  $user_alt_contact = '';
  $date_created = '';
  $active_status = '';
  $uid = '';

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
    	echo '<img src="'.base_url().'/uploads/users/customer/'.$user_profile_pic.'" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle">';
    }else{
       echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" id="ajaxImgUpload" class="profile-user-img img-fluid img-circle">';
    }
    ?>
    </div>
    <p align="center">Profile picture</p>
    <input type="file" name="file" id="file" class="d-none" onchange="onFileUpload(this);" accept="image/*">
    <button type="button" onclick="$('#file').trigger('click'); return true;" class="btn btn-primary btn-block btn-sm uploadBtn"><b>Add Picture</b></button>
    <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
    <input type="hidden" name="upload_dir" value="customer">
    </div>
    </form>
    <div id="alertMessage" class="callout callout-success rounded-0 py-2" style="display: none">
    <span id="alertMsg"></span>
    </div>
    </div>
    </div>           
    
    <div class="col-md-9">
    
    <?php if(!empty($message)){echo $message;}?>
    
    <form name="adminfrm" id="adminfrm" method="post" action="<?php if(empty($uid)){echo base_url().'/admin/customers?pm=users&action=add-new';}else{echo base_url().'/admin/customers?pm=users&action=edit-user&uid='.$uid;}?>" class="form-horizontal">
      <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
      <input type="hidden" name="user_profile_pic" id="user_profile_pic" value="<?=$user_profile_pic;?>">
      
      <div class="card card-success card-outline">
      <div class="card-header p-2">
      <ul class="nav nav-pills">
      <li class="nav-item"><a class="active" href="#settings" data-toggle="tab">
      <?php if(!empty($uid)){echo '<strong><i class="fas fa-user-edit text-info"></i> Edit User details</strong>';}else{echo '<strong><i class="fas fa-user-plus text-primary"></i> Add new customer</strong>';}?>
      </a></li>
      </ul>
      </div>
      <div class="card-body">
      <div class="tab-content">
      <div class="active tab-pane" id="settings">  
      
      <div class="form-group row">
      <label for="user_type" class="col-sm-3 col-form-label">User Type<span class="text-danger">*</span></label>
      <div class="col-sm-9">
      <input type="text" class="form-control" name="user_type" id="user_type" placeholder="user type" readonly value="Customer">
      </div>
      </div>  
      
      <div class="form-group row">
      <label for="userid" class="col-sm-3 col-form-label">User ID<span class="text-danger">*</span></label>
      <div class="col-sm-9">
      <input type="text" class="form-control" name="userid" id="userid" placeholder="userid" readonly value="<?=$userid;?>">
      </div>
      </div>
      
      <div class="form-group row">
      <label for="user_firstname" class="col-sm-3 col-form-label">First Name<span class="text-danger">*</span></label>
      <div class="col-sm-9">
      <input type="text" class="form-control" name="user_firstname" id="user_firstname" placeholder="Name" required value="<?=$user_firstname;?>">
      </div>
      </div>
      
      <div class="form-group row">
      <label for="user_lastname" class="col-sm-3 col-form-label">Last Name</label>
      <div class="col-sm-9">
      <input type="text" class="form-control" name="user_lastname" id="user_lastname" placeholder="Name" value="<?=$user_lastname;?>">
      </div>
      </div>
      
      <div class="form-group row">
      <label for="user_nickname" class="col-sm-3 col-form-label">Nick Name</label>
      <div class="col-sm-9">
      <input type="text" class="form-control" name="user_nickname" id="user_nickname" placeholder="Name" value="<?=$user_nickname;?>">
      </div>
      </div>  
      
      <div class="form-group row">
      <label for="user_contact" class="col-sm-3 col-form-label">Contact No.<span class="text-danger">*</span></label>  
      <div class="col-sm-9">
      <div class="row">
      <div class="col-sm-3">
      <input type="text" class="form-control" name="user_country_code" id="user_country_code" placeholder="Code" required value="<?=$user_country_code;?>">
      </div>
      <div class="col-sm-9">
      <input type="number" class="form-control" name="user_contact" id="user_contact" placeholder="Contact" required value="<?=$user_contact;?>">
      </div>
      </div>
      </div>
      </div>
      
      
      <div class="form-group row">
      <label for="user_alt_contact" class="col-sm-3 col-form-label">Secondary Contact</label>
      <div class="col-sm-9">
      <input type="number" class="form-control" name="user_alt_contact" id="user_alt_contact" placeholder="Alt. Contact" value="<?=$user_alt_contact;?>">
      </div>
      </div>         
      
      <div class="form-group row">
      <label for="user_email" class="col-sm-3 col-form-label">Email<span class="text-danger">*</span></label>
      <div class="col-sm-9">
      <input type="email" class="form-control" name="user_email" id="user_email" placeholder="Email" required value="<?=$user_email;?>">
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
					  $('#ajaxImgUpload').attr('src', '<?php echo base_url();?>/uploads/users/customer/'+res.data);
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

<?php
    if($viewtype == 'view-user')
    {
     $user_id = $user['user_id'];
      $userid = $user['userid'];
      $user_firstname = $user['user_firstname'];
      $user_lastname = $user['user_lastname'];
      $user_nickname = $user['user_nickname'];
      $user_profile_pic = $user['user_profile_pic'];
      $user_country_code = $user['user_country_code'];
      $user_email = $user['user_email'];
      $user_contact = $user['user_contact'];
      $user_alt_contact = $user['user_alt_contact'];
      $date_created = $user['date_created'];
      $active_status = $user['active_status'];
      $uid = $user['user_id'];
    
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
                                                    <td>Customer</td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">User ID</td>
                                                    <td><? echo $user_id?$user_id:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">First Name</td>
                                                    <td><? echo $user_firstname?$user_firstname:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Last Name</td>
                                                    <td><? echo $user_lastname?$user_lastname:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Nick Name</td>
                                                    <td><? echo $user_nickname?$user_nickname:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Contact No.</td>
                                                    <td><? echo $user_country_code?$user_country_code.''.$user_contact:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Secondary Contact</td>
                                                    <td><? echo $user_alt_contact?$user_alt_contact:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Email</td>
                                                    <td><? echo $user_email?$user_email:'--';?></td>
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
                    
                     <div class="col-md-6">
                
                        <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Shipping Details</strong>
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
                                                    <td scope="row">Name</td>
                                                    <td><?echo $shippingDetails['u_name']?$shippingDetails['u_name']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Flat/House No./ Building</td>
                                                    <td><?echo $shippingDetails['house_no']?$shippingDetails['house_no']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Street/Colony</td>
                                                    <td><?echo $shippingDetails['street_name']?$shippingDetails['street_name']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Landmark</td>
                                                    <td><?echo $shippingDetails['landmark']?$shippingDetails['landmark']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Pincode</td>
                                                    <td><?echo $shippingDetails['pincode']?$shippingDetails['pincode']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">City Name</td>
                                                    <td><?echo $shippingDetails['city_name']?$shippingDetails['city_name']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">State Name</td>
                                                    <td><?echo $shippingDetails['state_name']?$shippingDetails['state_name']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Country</td>
                                                    <td><?echo $shippingDetails['country']?$shippingDetails['country']:'--';?></td>
                                                </tr>
                                                <tr class="">
                                                    <td scope="row">Mobile</td>
                                                    <td><?echo $shippingDetails['country_code']?$shippingDetails['country_code'].' '.$shippingDetails['mobile_number']:'--';?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
               
                    </div>
                    
                     <div class="col-md-6">
                
                        <div class="card card-success card-outline">
                            <div class="card-header p-2">
                                <ul class="nav nav-pills">
                                    <li class="nav-item">
                                        <strong>Child Details</strong>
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
                                                    <th scope="row">S.No.</th>
                                                    <th scope="row">Child Image</th>
                                                    <th scope="row">Name</td>
                                                    <th scope="row">Child DOB               </th>
                                                    <th scope="row">Child Gender                 </th>
                                                </tr>
                                                
                                                <?php
                                                $count = 0;
                                                foreach($childDetails as $c_list){ 
                                                $count++;
                                                $dobDateTime = new DateTime($c_list->dob);
                                     $formattedDob = $dobDateTime->format('d F Y');
                                                ?>
                                                <tr class="">
                                                 <td><? echo $count; ?></td>                               <td><img src="<?php echo base_url(); ?>/uploads/users/child/<?php echo $c_list->child_image; ?>" alt="" style="width:50px;height:50px;border-radius:100px;"></td>
                                                    <td><?echo $c_list->child_name?$c_list->child_name:'--';?></td>
                                                    <td><?echo $formattedDob?$formattedDob:'--';?></td>
                                                    
                                                    <td><?echo $c_list->gender?ucfirst($c_list->gender):'--';?></td>
                                                    

                                                </tr>
                                                
                                                <?php } ?>
                                                
                                            </tbody>
                                        </table>
                                    </div>

                        
                                       
                        
                                    </div>
                                </div>
                        
                            </div>
                        </div> 
               
                    </div>
                
                </div>
            </div>
        </section>
   <?php }
?>
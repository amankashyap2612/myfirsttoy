<?php
$session = session(); 
// breadcrums / page contents
echo '
<div class="container my-2 pb-4">
<div class="row">
<div class="col-md-12">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 px-0 bg-transparent">
<li class="breadcrumb-item"><a href="'.base_url().'">Home</a></li>
<li class="breadcrumb-item active" aria-current="page">'.$pages['page_title'].'</li>
</ol>
</nav>
</div>
<div class="col-md-12">
<div class="card rounded-0">';

include('navs.php');
?>

<style>
.circleimg {    
    width: 150px;
    height: 150px;
    object-fit: cover;
    overflow: hidden;
    border-radius: 50%;
    background-color: #000;
    border: 2px solid;
    object-fit: cover;
} 
	
.userprofilepic{
    width: 100%;
    height: 100%;
    object-fit: cover;
	}
.btn-pen{
	position: absolute;
    top: -5px;
    right: 32px;
    background: #ccc;
    padding: 2px 5px;
}

.profile-user-img {
  width: 125px;
  box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
}

.avatar-upload {
  position: relative;
  max-width: 205px;
  margin: auto;
  margin-bottom: 20px;
}
.avatar-upload .avatar-edit {
  position: absolute;
  right: 40px;
  z-index: 1;
  top: 90px;
}
.avatar-upload .avatar-edit.pr-edit {
  position: absolute;
  right: -60px;
  z-index: 1;
  top: 60px;
}
.avatar-upload .avatar-edit.ch-edit {
  position: absolute;
  right: -130px;
  z-index: 1;
  top: 60px;
}
.avatar-upload .avatar-edit input {
  display: none;
}
.avatar-upload .avatar-edit input + label {
  display: inline-block;
  width: 34px;
  height: 34px;
  margin-bottom: 0;
  border-radius: 100%;
  //background: #FFFFFF;
  //border: 1px solid #d2d6de;
  //box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
  cursor: pointer;
  font-weight: normal;
  transition: all 0.2s ease-in-out;
}
.avatar-upload .avatar-edit input + label:hover {
  background: #f1f1f1;
  border-color: #d6d6d6;
}
.fa-camera:before {
    content: "\f030";
    padding: 0;
    position: absolute;
    top: 10px;
    left: 10px;
    color: cornflowerblue;
}
.pad-r{
  padding-right: 30px;
}
b,strong{
  font-weight: 500;
}
</style>

<div class="col-md-9">
<div class="tab-content p-2" id="myTabContent">


<div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="home-tab">
<h2 class="pt-2">Profile settings</h2>
<hr>
<div class="container">
<div class="row py-4">
<div class="col-md-8">
    
    <?php if (session()->getFlashdata('basic_detail_success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('basic_detail_success') ?>
    </div>
<?php endif; ?>

<!-- Display error message -->
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php echo $udata['user_firstname']?$udata['user_firstname'].' '.$udata['user_lastname']:$session->get('user_firstname');?><br><small class="text-secondary">Guardian</small>
<p><a href="<?=base_url();?>/user/edit-basic-detail/"><i class="mdi mdi-pencil-box-outline edit-btn"></i></a></p>
</div>
<div class="col-md-3 text-center">



              <div class="avatar-upload">
                <div class="avatar-edit pr-edit">
                  
                  <form method="post" id="form-image" action="<?=base_url();?>/achangepropic" enctype="multipart/form-data">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
                    <input type='file' name="userpic" id="imageUpload" accept=".png, .jpg, .jpeg" />
                    <label for="imageUpload"><i class="fa fa-edit" aria-hidden="true"></i></label>
                  
                </div>
                <div class="avatar-preview">
                  <div class="circleimg">
<?php if (isset($udata['user_profile_pic']) && !empty(($udata['user_profile_pic']))) {?>
            <img src="<?=base_url();?>/uploads/users/customer/<?php echo $udata['user_profile_pic'];?>" class="userprofilepic" id="imagePreview" />
        <?php } else {
        
        if($session->get('user_profile_pic')){
            ?>
            <img src="<?=base_url();?>/uploads/users/customer/<?php echo $session->get('user_profile_pic');?>" class="userprofilepic" id="imagePreview" />
            
            <?php
        }else{
           ?>
             <img src="<?=base_url();?>/assets/imgs/default-user.jpg" class="userprofilepic" id="imagePreview"/>
           <?php
        }
        
        ?>
        
        
          
        <?php } ?></div>
                </div>
              </div>

<!--<label for="inputField" class="btn btn-pen">Change Picture</label>
<input type="file" id="inputField" name="userpic" style="display:none" />-->

<input type="submit" value="Upload" />
</form>
</div>


<div class="col-md-1 text-center"></div>
</div>

<div>
<div class="row border">
<div class="col-md-11 bg-light pt-2"><strong>My Contact</strong></div>
<div class="col-md-1 bg-light text-center"></div>
</div>
</div>

<div class="row py-4">
<div class="col-md-8">
<p><small><strong><span class="pad-r">Email ID:</span></strong> <?php echo $session->get('user_email');?></small>&nbsp;&nbsp;  <a href="<?=base_url();?>/user/edit-email"><i class="mdi mdi-pencil-box-outline edit-btn"></i></a></p>
<p><small><strong><span class="pad-r">Mobile No.:</span></strong><?php echo $session->get('user_contact');?></small>&nbsp;&nbsp;  <i class="mdi mdi-pencil-box-outline edit-btn"></i></p>

<p><i class="mdi mdi-check-circle text-success"></i> <small>Your Mobile Number has been Verified</small></p>
   
</div>
<div class="col-md-4">
<small>
<p><b>Your Mobile Number is Verified</b></p>
<p class="text-secondary">By verifying your mobile number with us you can now Shop'n'Earn Club Cash at our FirstCry.com stores too! To earn Club Cash on store purchases, simply provide your verified mobile number at the time of billing.</p>
<p><a href="#">T&C Apply</a></p>
</small>
</div>
</div>


<div class="row py-2 bg-light mb-3 border">
<div class="col-md-12 bg-light"><strong>Child Details</strong></div>
</div>

<form method="post" action="<?=base_url();?>/user/add-child-details" name="childDetials" id="childDetials" enctype="multipart/form-data">
<div class="row py-4">
<div class="col-md-12"></div>
<div class="col-md-9">
<div class="alert alert-warning mb-3 p-2 rounded-0"><small>Please enter your child details so that we can help in choosing the best products for your child</small></div>

<div class="row mt-4">
    <div class="col-md-12">
       <?php
       $count = 0;
       foreach ($cdata as $c_list) { 
       $count++;
       $dobDateTime = new DateTime($c_list->dob);
       $formattedDob = $dobDateTime->format('d F Y');
       ?>
        <div class="row">
            <div class="col-md-6">
                <ul>
                    <li><strong>[<?php echo $count; ?>] CHILD</storng></li>
                    <li><small><strong>Name - </strong><?php echo $c_list->child_name; ?></small></li>
                    <li><small><strong>DOB - </strong><?php echo $formattedDob; ?></small></li>
                    <li><small><strong>Gender - </strong><?php echo ucfirst($c_list->gender); ?></small></li>
                 </ul>
                 
                <a href="<?=base_url();?>/user/edit-child-details/<?= $c_list->id; ?>"><span style="color:green;">Edit</span></a>&nbsp;&nbsp;&nbsp;
                <a href="<?=base_url();?>/user/delete-child-details/<?= $c_list->id; ?>"><span style="color:red;">Delete</span></a>
                 
            </div>
            <div class="col-md-6">
             <?php if($c_list->child_image){ ?>
             <img src="<?= base_url('uploads/users/child/' . $c_list->child_image); ?>" width="100px" height="100px" style="object-fit: cover;"/>
            <?php }?>
            </div>
            
        </div>
    <?php } ?>
    <hr>
    </div>
</div>
<div class="row mt-4">
<div class="col-md-9"> 

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Name</small></div>
<div class="col-md-8"><input type="text" name="child_name" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Date of Birth</small></div>
<div class="col-md-8"><input type="date" name="dob" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Gender</small></div>
<div class="col-md-8">
<div class="border px-2 py-1 rounded">
<table width="160">
<tr>
<td><input type="radio" name="gender" value="boy" id="chgender_0" checked="checked" /> Boy</td>
<td><input type="radio" name="gender" value="girl" id="chgender_1" /> Girl</td>
</tr>
</table>
</div>
</div>
</div>

<div class="row mb-3">
<div class="col-md-12 text-right">
    <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
    <input type="hidden" name="user_id" value="<?php echo $session->get('user_id'); ?>">

</div>
</div>

</div>
<div class="col-md-3 text-center">
 <div class="avatar-upload">
                <div class="avatar-edit ch-edit">
                  
                  
                    <input type='file' name="child_image" id="childimageUpload" accept=".png, .jpg, .jpeg" />
                    <label for="childimageUpload"><i class="fa fa-edit" aria-hidden="true"></i></label>
                  
                </div>
                <div class="avatar-preview">
                  <div class="circleimg">
<img src="<?=base_url();?>/assets/imgs/default-user.jpg" class="userprofilepic" id="childimagePreview" />
        </div>
                </div>
                
                
              </div>
</div>
<div class="col-md-12">
    <button name="cancel" class="btn btn-secondary btn-sm" type="reset">CANCEL</button> <button name="save" class="btn btn-sm px-4 theme_bg_yellow text-white" type="submit">SAVE</button>
</div>
</div>


</div>
</div>
</form>

<div class="row py-2 bg-light mb-3 border">
<div class="col-md-12 bg-light pt-2"><strong>My Address Book</strong><i class="mdi mdi-pencil-box-outline edit-btn" onclick="edit_address_book()" style="float:right;"></i></div>
</div>

<form  method="post" action="<?=base_url();?>/user/shipping-address" name="updateShippingAddressForm" id="updateShippingAddressForm">
<div class="row py-4">
<div class="col-md-9">
<div class="alert alert-warning mb-3 p-2 rounded-0"><small>Add an address for delivery in your address book and make checkout faster</small></div>
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<!-- Display error message -->
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>
<!-shipping address--->
<div class="row mt-4">
<div class="col-md-9">

<div id="edit_address_book_view">
    <div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>Name</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['u_name']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>Flat/House No./ Building</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['house_no']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>Street/Colony</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['street_name']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>Landmark</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['landmark']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>Pincode</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['pincode']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>City Name</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['city_name']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>State Name</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['state_name']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>Country</strong></small></div>
<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['country']:'';?></small></div>
</div>

<div class="row mb-3">
<div class="col-md-6 text-secondary"><small><strong>Mobile</strong></small></div>

<div class="col-md-6"><small>:&nbsp;&nbsp;<?php echo $userShippingAddressData?$userShippingAddressData['country_code']:'';?> <?php echo $userShippingAddressData?$userShippingAddressData['mobile_number']:'';?></small></div>
</div>
</div>




<div id="edit_address_book_box" style="display:none;">
    <div class="row mt-4">
<div class="col-md-12">

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Name</small></div>
<div class="col-md-8"><input type="text" name="u_name" class="form-control" value="<?php echo $userShippingAddressData?$userShippingAddressData['u_name'] :'';?>"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Flat/House No./ Building</small></div>
<div class="col-md-8"><input type="text" name="house_no" value="<?php echo $userShippingAddressData?$userShippingAddressData['house_no']:'';?>" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Street/Colony Name</small></div>
<div class="col-md-8"><input type="text" name="street_name" value="<?php echo $userShippingAddressData?$userShippingAddressData['street_name']:'';?>" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Landmark (optional)</small></div>
<div class="col-md-8"><input type="text" name="landmark" value="<?php echo $userShippingAddressData?$userShippingAddressData['landmark']:'';?>" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Pincode</small></div>
<div class="col-md-8"><input type="text" name="pincode" value="<?php echo $userShippingAddressData?$userShippingAddressData['pincode']:'';?>" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>City Name</small></div>
<div class="col-md-8"><input type="text" value="<?php echo $userShippingAddressData?$userShippingAddressData['city_name']:'';?>" name="city_name" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>State Name</small></div>
<div class="col-md-8"><input type="text" value="<?php echo $userShippingAddressData?$userShippingAddressData['state_name']:'';?>" name="state_name" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Country</small></div>
<div class="col-md-8"><input type="text" value="<?php echo $userShippingAddressData?$userShippingAddressData['country']:'';?>" name="country" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Mobile</small></div>
<div class="col-md-3"><input type="text" value="<?php echo $userShippingAddressData?$userShippingAddressData['country_code']:'';?>" name="country_code" class="form-control"></div>
<div class="col-md-5" style="margin-left:0px;padding-left:0px;"><input type="text" value="<?php echo $userShippingAddressData?$userShippingAddressData['mobile_number']:'';?>" name="mobile_number" class="form-control"></div>
</div>

<input type="hidden" name="user_id" value="<?php echo $session->get('user_id'); ?>">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="row mb-3">
<div class="col-md-12 text-right">
<button name="cancel" class="btn btn-secondary btn-sm" onclick="edit_address_book_cancel()" type="reset">CANCEL</button> <button name="submit" class="btn btn-sm px-4 theme_bg_yellow text-white" type="submit">SAVE</button>
</div>
</div>

</div>
</div>
</div>

</div>
</div>
</form>

<div class="row py-2 bg-light mb-3 border">
<div class="col-md-12 bg-light pt-2"><strong>Change Password</strong></div>
</div>

<form method="post"  action="<?=base_url();?>/user/change-password"name="changePass" id="changePass">
<div class="row py-4">
<div class="col-md-12">
<div class="alert alert-warning px-2 py-1 pill"><small>Password must be at least 8 characters long with 1 Uppercase, 1 Lowercase & 1 Numeric character.</small></div>
<?php if (session()->getFlashdata('success1')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success1') ?>
    </div>
<?php endif; ?>

<!-- Display error message -->
<?php if (session()->getFlashdata('error1')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error1') ?>
    </div>
<?php endif; ?>
<div class="row mt-4">
<div class="col-md-9">
<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Current Password</small></div>
<div class="col-md-8"><input type="text" name="currpass" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>New Password</small></div>
<div class="col-md-8"><input type="text" name="newpass" class="form-control"></div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Confirm Password</small></div>
<div class="col-md-8"><input type="text" name="confirmpass" class="form-control"></div>
</div>


<div class="row mb-3">
<div class="col-md-12 text-right">
    <input type="hidden" name="user_id" value="<?php echo $session->get('user_id'); ?>">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<button name="cancel" class="btn btn-secondary btn-sm" type="reset">CANCEL</button> <button name="save" class="btn btn-sm px-4 theme_bg_yellow text-white" type="submit">SAVE</button>
</div>
</div>

</div>
</div>

</div>
</div>
</form>

<div class="row py-2 bg-light mb-3 border">
<div class="col-md-12 bg-light pt-2"><strong>My Subscription</strong></div>
</div>


<div class="row py-4">
<div class="col-md-6">
<small>
<p><i class="mdi mdi-email text-success"></i> Receive our Top Offer Details Via Email</p>
<p><i class="mdi mdi-message text-success"></i> Receive Top Deals Via SMS</p>
</small>
</div>
<div class="col-md-6">
<p><input type="checkbox" name="offersbymail" value="1" checked="checked"></p>
<p><input type="checkbox" name="offersbysms" value="1" checked="checked"></p>
</div>
</div>


</div>
</div>
<!-- profile tab end -->


</div>
</div>

</div>
</div>
<!-- /.container -->

</div>
</div>
</div>
</div>

</div>
</div>

<input type="hidden" id="email_send_otp_url" value="<?=base_url();?>/user/email-send-otp">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<script>

$(document).ready(function(){

  $("#imageUpload").change(function(data){

    var imageFile = data.target.files[0];
    var reader = new FileReader();
    reader.readAsDataURL(imageFile);

    reader.onload = function(evt){
      $('#imagePreview').attr('src', evt.target.result);
      $('#imagePreview').hide();
      $('#imagePreview').fadeIn(650);
    }
    
  });
});

$(document).ready(function(){

 $("#childimageUpload").change(function(data){

    var childimageFile = data.target.files[0];
    var reader = new FileReader();
    reader.readAsDataURL(childimageFile);

    reader.onload = function(evt){
      $('#childimagePreview').attr('src', evt.target.result);
      $('#childimagePreview').hide();
      $('#childimagePreview').fadeIn(650);
    }
    
  });
});


// edit address book

function edit_address_book()
{
    document.getElementById("edit_address_book_box").style.display = "block";
    document.getElementById("edit_address_book_view").style.display = "none";
}
function edit_address_book_cancel()
{
    document.getElementById("edit_address_book_box").style.display = "none";
    document.getElementById("edit_address_book_view").style.display = "block";
}
</script>
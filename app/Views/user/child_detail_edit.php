<?php
$session = session();
// breadcrums / page contents
echo '
<div class="container my-2 pb-4">
<div class="row">
<div class="col-md-12">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 px-0 bg-transparent">
<li class="breadcrumb-item"><a href="' . base_url() . '">Home</a></li>
<li class="breadcrumb-item active" aria-current="page">' . $pages['page_title'] . '</li>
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

    .userprofilepic {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .btn-pen {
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

    .avatar-upload .avatar-edit input {
        display: none;
    }

    .avatar-upload .avatar-edit input+label {
        display: inline-block;
        width: 34px;
        height: 34px;
        margin-bottom: 0;
        border-radius: 100%;
        background: #FFFFFF;
        border: 1px solid #d2d6de;
        box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
        cursor: pointer;
        font-weight: normal;
        transition: all 0.2s ease-in-out;
    }

    .avatar-upload .avatar-edit input+label:hover {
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
</style>

<div class="col-md-9 pt-5">
<!--edit email-->
   <form method="post" action="<?=base_url();?>/user/add-child-details" name="childDetials" id="childDetials" enctype="multipart/form-data">
        <div class="row mt-4">
<div class="col-md-9"> 

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Name</small></div>
<div class="col-md-8"><input type="text" name="child_name" value="<?= $cdata['child_name']; ?>" class="form-control"></div>
</div>
  <?php
    $dobDateTime = new DateTime($c_list->dob);
$formattedDob = $dobDateTime->format('Y-m-d'); 
    ?>
<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Date of Birth</small></div>
<div class="col-md-8"><input type="date" name="dob" class="form-control" value="<?= $formattedDob; ?>"> </div>
</div>

<div class="row mb-3">
<div class="col-md-4 text-secondary"><small>Gender</small></div>
<div class="col-md-8">
<div class="border px-2 py-1 rounded">
<table width="160">
<tr>
  
<td><input type="radio" name="gender" value="boy" id="chgender_0" <?php echo $cdata['gender'] == 'boy'?'checked':''; ?>  /> Boy</td>
<td><input type="radio" <?php echo $cdata['gender'] == 'girl'?'checked':''; ?> name="gender" value="girl" id="chgender_1" /> Girl</td>
</tr>
</table>
</div>
</div>
</div>

<div class="row mb-3">
<div class="col-md-12 text-right">
    <input type="hidden"  name="id" value="<?= $cdata['id']; ?>"/>
    <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
    <input type="hidden" name="user_id" value="<?php echo $session->get('user_id'); ?>">

</div>
</div>

</div>
<div class="col-md-3 text-center">
 <div class="avatar-upload">
                <div class="avatar-edit">
                  
                  
                    <input type='file' name="child_image" id="childimageUpload" accept=".png, .jpg, .jpeg" />
                    <label for="childimageUpload"><i class="fa fa-camera" aria-hidden="true"></i></label>
                  
                </div>
                <div class="avatar-preview">
                  <div class="circleimg">
<?php 
if($cdata['child_image'])
{
?>
<img src="<?=base_url();?>/uploads/users/child/<?= $cdata['child_image'];?>" class="userprofilepic" id="childimagePreview" />
<?php }else{ ?>
<img src="<?=base_url();?>/assets/imgs/default-user.jpg" class="userprofilepic" id="childimagePreview" />
<?php } ?>

        </div>
                </div>
                
                
              </div>
</div>
<div class="col-md-12 text-center">
    <button name="cancel" class="btn btn-secondary btn-sm" type="reset">CANCEL</button> <button name="save" class="btn btn-sm px-4 theme_bg_yellow text-white" type="submit">SAVE</button>
</div>
</div>
    </form>
<!-end-edit email-->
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
<script>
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
</script>
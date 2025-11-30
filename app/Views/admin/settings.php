<?php $session = session();?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.css" />

<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Settings</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Settings..</li>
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
<?php 
if(!empty($app['app_logo'])){
echo '<img src="'.base_url().'/uploads/images/'.$app['app_logo'].'" class="img-fluid" id="ajaxImgUpload" alt="'.$app['app_logo'].'">';
}else{
echo '<img src="'.base_url().'/assets/imgs/mft_logo_new.png" class="img-fluid" id="ajaxImgUpload" alt="'.$app['app_logo'].'">';
}
?>
</div>
<p align="center">APP Logo</p>
<input type="file" name="applogo" id="img-crop" accept="image/*" class="d-none">
<button type="button" onclick="$('#img-crop').trigger('click'); return true;" class="btn btn-info btn-block btn-sm"><b>Change Logo</b></button>
</div>
</div>

<div class="card card-primary card-outline">
<div class="card-body box-profile">
<div class="text-center mb-2">
<?php 
if(!empty($session->get('app_icon'))){
echo '<img src="'.base_url().'/uploads/images/'.$session->get('app_icon').'" class="img-fluid img-circle" alt="'.$session->get('app_icon').'">';
}else{
echo '<img src="'.base_url().'/assets/imgs/favicon.png" class="img-fluid" alt="'.$session->get('app_icon').'">';
}
?>
</div>
<p align="center">Site Icon</p>
<input type="file" name="siteicon" id="siteicon" class="d-none">
<button type="button" onclick="$('#siteicon').trigger('click'); return true;" class="btn btn-secondary btn-block btn-sm"><b>Change Icon</b></button>
</div>
</div>

<p class="text-center text-danger"><small>Last Update: 
<?php 
$date=date_create($app['last_updated']);
echo  date_format($date,"d M Y h:i A");
?></small></p>

</div>           

<div class="col-md-9">
<?php if(!empty($message)){echo $message;}?>
<form name="adminfrm" id="adminfrm" method="post" action="<?php echo base_url();?>/admin/settings" class="form-horizontal">

  <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
  <input type="hidden" name="id" value="<?=$app['id'];?>">
  <input type="hidden" name="app_logo" id="app_logo" value="<?=$app['app_logo'];?>">
  <input type="hidden" name="app_icon" id="app_icon" value="<?=$app['app_icon'];?>">
  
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
  <label for="app_url" class="col-sm-3 col-form-label text-danger">APP Home URL<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="app_url" id="app_url" placeholder="app home url" value="<?=$app['app_url'];?>">
  </div>
  </div> 

  
  <div class="form-group row">
  <label for="app_address" class="col-sm-3 col-form-label">Address<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="app_address" id="app_address" placeholder="Address" value="<?=$app['app_address'];?>" required>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="app_city" class="col-sm-3 col-form-label">City<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="app_city" id="app_city" placeholder="City" value="<?=$app['app_city'];?>" required>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="app_state" class="col-sm-3 col-form-label">State<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="app_state" id="app_state" placeholder="State" value="<?=$app['app_state'];?>" required>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="app_pincode" class="col-sm-3 col-form-label">Pincode<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="number" class="form-control" name="app_pincode" id="app_pincode" placeholder="pincode" value="<?=$app['app_pincode'];?>" required>
  </div>
  </div> 
  
  <div class="form-group row">
  <label for="app_email" class="col-sm-3 col-form-label">Email ID<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="app_email" id="app_email" placeholder="Email" value="<?=$app['app_email'];?>" required>
  </div>
  </div> 
  
  <div class="form-group row">
  <label for="app_contact" class="col-sm-3 col-form-label">Contact No.<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <input type="number" class="form-control" name="app_contact" id="app_contact" placeholder="Contact" value="<?=$app['app_contact'];?>" required>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="app_secondary_contact" class="col-sm-3 col-form-label">Secondary Contact No.</label>
  <div class="col-sm-9">
  <input type="number" class="form-control" name="app_secondary_contact" id="app_secondary_contact" placeholder="Contact" value="<?=$app['app_secondary_contact'];?>">
  </div>
  </div>   
    
  <div class="form-group row">
  <label for="app_active_status" class="col-sm-3 col-form-label text-danger">Active Status<span class="text-danger">*</span></label>
  <div class="col-sm-9">
  <table width="200">
  <tr>
  <td><label><input type="radio" name="app_active_status" value="1" id="app_active_status_0" <?php if($app['app_active_status']==1){echo 'checked';}?>> 
  <span class="text-success">Active</span></label></td>
  </tr>
  <tr>
  <td><label class="text-danger"><input type="radio" name="app_active_status" value="2" id="app_active_status_1" <?php if($app['app_active_status']==2){echo 'checked';}?>> Maintenance</label></td>
  </tr>
  </table>
  </div>  

  </div>
  </div>
  
  </div>
  </div>
  
  <div class="card card-dark card-outline">
  <div class="card-header p-2">
  <ul class="nav nav-pills">
  <li class="nav-item"><a class="active text-dark" href="#settings" data-toggle="tab"><strong><i class="fas fa-lock text-dark"></i> Social URLs</strong></a></li>
  </ul>
  </div>
  <div class="card-body">
  <div class="tab-content">
  <div class="active tab-pane" id="settings">
  
  <div class="form-group row">
  <label for="app_facebook" class="col-sm-3 col-form-label">Facebook#</label>
  <div class="col-sm-9">
  <input type="text" class="form-control" name="app_facebook" id="app_facebook" placeholder="link url" value="<?=$app['app_facebook'];?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="app_youtube" class="col-sm-3 col-form-label">Youtube#</label>
  <div class="col-sm-9 position-relative">
  <input type="text" class="form-control" name="app_youtube" id="app_youtube" placeholder="link url" value="<?=$app['app_youtube'];?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="app_linkedIn" class="col-sm-3 col-form-label">LinkedIn#</label>
  <div class="col-sm-9 position-relative">
  <input type="text" class="form-control" name="app_linkedIn" id="app_linkedIn" placeholder="link url" value="<?=$app['app_linkedIn'];?>">
  </div>
  </div> 
  
  
<div class="form-group row">
  <label for="app_twitter" class="col-sm-3 col-form-label">Twitter#</label>
  <div class="col-sm-9 position-relative">
  <input type="text" class="form-control" name="app_twitter" id="app_twitter" placeholder="link url" value="<?=$app['app_twitter'];?>">
  </div>
  </div>
  
  
<div class="form-group row">
  <label for="app_instagram" class="col-sm-3 col-form-label">Instagram#</label>
  <div class="col-sm-9 position-relative">
  <input type="text" class="form-control" name="app_instagram" id="app_instagram" placeholder="link url" value="<?=$app['app_instagram'];?>">
  </div>
  </div>
  
<div class="form-group row">
  <label for="app_whatsapp" class="col-sm-3 col-form-label">Whatsapp#</label>
  <div class="col-sm-9 position-relative">
  <input type="text" class="form-control" name="app_whatsapp" id="app_whatsapp" placeholder="link url" value="<?=$app['app_whatsapp'];?>">
  </div>
  </div>       
  
  </div>  
  </div>
  
  </div>
  </div>
  
  <div class="form-group row pb-4">
  <div class="offset-sm-9 col-sm-3">
  <input type="submit" class="btn btn-success btn-block" name="submit" value="Update Settings">
  </div>
  </div>
</form>
</div>

</div>
</div>
</section>

<div id="imageModel" class="modal fade bd-example-modal-md" role="dialog">
<div class="modal-dialog modal-md">
  <div class="modal-content">
      <div class="modal-header">
          <h4 class="modal-title">Crop and Resize Image</h4>
      </div>
      <div class="modal-body">
          <div id="img_prev" style="width:400px;margin:auto"></div>          
      </div>
      <div class="modal-footer">
      <table align="right">
      <tr>
      <td><button class="btn btn-primary btn-block crop_my_image">Crop</button></td>
      <td><button type="button" class="btn btn-default" data-dismiss="modal">Close</button></td>
      </tr>
      </table>
      </div>
  </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.js"></script>
<script type="text/javascript">
$(document).ready(function () {
	$image_crop = $('#img_prev').croppie({
		enableExif: true,
		viewport: {
			width: 150,
			height: 46,
			type: 'square' // square,circle
		},
		boundary: {
			width: 320,
			height: 320
		}
	});
	$('#img-crop').on('change', function () {
		var reader = new FileReader();
		reader.onload = function (event) {
			$image_crop.croppie('bind', {
				url: event.target.result
			}).then(function () {				
			});
		}
		reader.readAsDataURL(this.files[0]);
		$('#imageModel').modal('show');
	});
	$('.crop_my_image').click(function (event) {
		$image_crop.croppie('result', {
			type: 'canvas',
			size: 'viewport'
		}).then(function (response) {
			var csrf_hash = $('.txt_csrf').val();
			$.ajax({
				type: 'post',
				dataType: "json",
				cache: false,
				url: "<?php echo base_url('admin/upload-logo'); ?>",
				data: {"image": response,"csrf_test_name": csrf_hash},
				success: function (result) {
					console.log(result);
					$('#imageModel').modal('hide');
					$('#app_logo').val(result.data);
					$('#ajaxImgUpload').attr('src', '<?php echo base_url();?>/uploads/images/'+result.data);
					$('.txt_csrf').val(result.csrf_token);
				}
			})
		});
	});
});
</script>

<!-- page content end -->
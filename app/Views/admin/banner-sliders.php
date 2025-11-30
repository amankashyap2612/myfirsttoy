<?php 
$session = session();
?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Banner Sliders</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Banner sliders</li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->

<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-6">

<?php if(isset($validation)):?>
<div class="border border-danger px-2 py-1 mb-2">
<i class="fas fa-info-circle text-danger"></i> <strong class="text-danger">Error!</strong>
<small><?php echo $validation->listErrors(); ?></small>
</div>      
<?php endif;?> 
      
<?php if(!empty($message)){echo $message;}?>
<?php if(isset($_GET['action']) && ($_GET['action']=='add-banner' || $_GET['action']=='edit-banner' || $_GET['action']=='update-banner')){?>

<?php
if(isset($_GET['editid'])){
  $slide_parent_title = $edit['slide_parent_title'];
  $slide_short_desc = $edit['slide_short_desc'];
  $slide_img_url = $edit['slide_img_url'];
  $active_status = $edit['active_status'];
  $id = $edit['id'];
}else{
  $slide_parent_title = '';
  $slide_short_desc = '';
  $slide_img_url = '';
  $active_status = '';
  $id = '';
}
?>

<div class="card card-primary card-outline">
<div class="card-body">
<div class="formFields position-relative">
<form name="adminfrm" id="adminfrm" enctype="multipart/form-data" method="post" action="<?php if(empty($id)){echo base_url().'/admin/banner-sliders?pm=banners&cm=banners&action=add-banner';}else{
echo base_url().'/admin/banner-sliders?pm=banners&cm=banners&action=update-banner';}?>" class="form-horizontal">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="id" id="id" value="<?=$id;?>">

<div class="row">
<div class="col-sm-12">
<label for="slide_parent_title" class="col-sm-12 col-form-label">Banner Name<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="slide_parent_title" id="slide_parent_title" placeholder="Banner name" value="<?=$slide_parent_title;?>" required>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="slide_short_desc" class="col-sm-12 col-form-label">Short Description</label>
<textarea class="form-control" name="slide_short_desc" id="slide_short_desc" placeholder="Short description"><?=$slide_short_desc;?></textarea>
</div>
</div>

<div class="row">
<div class="col-sm-6">

<div class="Thumbnails pt-4">
<div class="mb-2">
<?php 
if(!empty($edit['slide_img_url'])){
echo '<img src="'.base_url().'/uploads/banners/'.$edit['slide_img_url'].'" id="ajaxImgUpload" alt="'.$edit['slide_img_url'].'" width="150" height="60">';
}else{
echo '<img src="'.base_url().'/uploads/banners/banner-thumb.jpg" id="ajaxImgUpload" alt="Brand thumbnail" width="150" height="60">';
}
?>
<p><small>Desktop:1920x600, Mobile:750x65px</small></p>
</div>
<input type="file" name="file" id="file" class="d-none" onchange="onFileUpload(this);" accept="image/*">
<button type="button" onclick="$('#file').trigger('click'); return true;" class="btn btn-outline-info btn-sm uploadBtn"><b>Add Banner Image</b></button>
<input type="hidden" name="upload_dir" id="upload_dir" value="banners"/> 
</div>

</div>

<div class="col-sm-6 text-right">
<div class="col-sm-12 py-4 my-2">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="active_status" id="active_status" value="1" <?php if(empty($id)){
echo 'checked';
}elseif($active_status==1){
echo 'checked';
}?>>
<label class="form-check-label">
<?php if($active_status==1){echo 'Active';}else{echo 'Inactive';}?>
</label>
</div>
</div>


<button type="button" class="btn btn-info" onClick="javascript:void(history.back());">Cancel</button>
<?php
if(!empty($id)){
	echo '<input type="submit" name="submit" class="btn btn-warning px-5" value="Update">';
}else{
	echo '<input type="submit" name="submit" class="btn btn-success px-5" value="Create">';
}
?>
</div>
</div>
</form>
</div>


</div>
</div>

<?php }elseif(isset($_GET['action']) && ($_GET['action']=='add-slide' || $_GET['action']=='edit-slide' || $_GET['action']=='update-slide')){?>

<?php
if(isset($_GET['editid'])){
  $slide_title = $edit['slide_title'];
  $slide_short_desc = $edit['slide_short_desc'];
  $slide_url = $edit['slide_url'];
  $slide_parent_id = $edit['slide_parent_id'];
  $slide_parent_title = $edit['slide_parent_title'];
  $slide_img_url = $edit['slide_img_url'];
  $active_status = $edit['active_status'];
  $id = $edit['id'];
}else{
  $slide_title = '';
  $slide_short_desc = '';
  $slide_url = '';
  $slide_parent_id = '';
  $slide_parent_title = '';
  $slide_img_url = '';
  $active_status = '';
  $id = '';
}
?>

<div class="card card-primary card-outline">
<div class="card-body">
<div class="formFields position-relative">
<form name="adminfrm" id="adminfrm" enctype="multipart/form-data" method="post" action="<?php if(empty($id)){echo base_url().'/admin/banner-sliders?pm=banners&cm=banners&action=add-slide';}else{
echo base_url().'/admin/banner-sliders?pm=banners&cm=banners&action=update-slide';}?>" class="form-horizontal">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="id" id="id" value="<?=$id;?>">
<input type="hidden" name="slide_parent_id" id="slide_parent_id" value="<?=$slide_parent_id;?>">

<div class="row">
<div class="col-sm-12">
<label for="slide_parent_title" class="col-sm-12 col-form-label">Select Banner<span class="text-danger">*</span></label>
<select class="form-control" name="slide_parent_title" id="slide_parent_title" onChange="setparentID(this);" required>
<?php
if(!empty($slide_parent_title)){
	
  foreach($banners as $banner):
	  
	  if($banner['id'] == $slide_parent_id){
	    echo '<option pid='.$banner['id'].' value='.$banner['slide_parent_title'].' selected>'.$banner['slide_parent_title'].'</option>';
	  }
	
  endforeach;
	
}else{
	echo '<option pid="" value="" selected>Select banner</option>';
}
if($banners){
foreach($banners as $banner):
	
  echo '<option pid='.$banner['id'].' value='.$banner['slide_parent_title'].'>'.$banner['slide_parent_title'].'</option>';
  
endforeach;
}
?>
</select>

</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="slide_title" class="col-sm-12 col-form-label">Slide Title<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="slide_title" id="slide_title" placeholder="slide title" value="<?=$slide_title;?>" required>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="slide_short_desc" class="col-sm-12 col-form-label">Short Description</label>
<textarea class="form-control" name="slide_short_desc" id="slide_short_desc" placeholder="Short description"><?=$slide_short_desc;?></textarea>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="slide_url" class="col-sm-12 col-form-label">Open URL</label>
<input type="text" class="form-control" name="slide_url" id="slide_url" placeholder="Enter full open url" value="<?=$slide_url;?>">
</div>
</div>

<div class="row">
<div class="col-sm-6">

<div class="Thumbnails pt-4">
<div class="mb-2">
<?php 
if(!empty($edit['slide_img_url'])){
echo '<img src="'.base_url().'/uploads/banners/'.$edit['slide_img_url'].'" id="ajaxImgUpload" alt="'.$edit['slide_img_url'].'" width="150" height="60">';
}else{
echo '<img src="'.base_url().'/uploads/banners/banner-thumb.jpg" id="ajaxImgUpload" alt="Brand thumbnail" width="150" height="60">';
}
?>
<p><small>Desktop:1920x600, Mobile:750x65px</small></p>
</div>
<input type="file" name="file" id="file" class="d-none" onchange="onFileUpload(this);" accept="image/*">
<button type="button" onclick="$('#file').trigger('click'); return true;" class="btn btn-outline-info btn-sm uploadBtn"><b>Add Banner Image</b></button>
<input type="hidden" name="upload_dir" id="upload_dir" value="banners"/> 
</div>

</div>

<div class="col-sm-6 text-right">
<div class="col-sm-12 py-4 my-2">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="active_status" id="active_status" value="1" <?php if(empty($id)){
echo 'checked';
}elseif($active_status==1){
echo 'checked';
}?>>
<label class="form-check-label">
<?php if($active_status==1){echo 'Active';}else{echo 'Inactive';}?>
</label>
</div>
</div>

<button type="button" class="btn btn-info" onClick="javascript:void(history.back());">Cancel</button>
<?php
if(!empty($id)){
	echo '<input type="submit" name="submit" class="btn btn-warning px-5" value="Update">';
}else{
	echo '<input type="submit" name="submit" class="btn btn-success px-5" value="Create">';
}
?>
</div>
</div>
</form>
</div>


</div>
</div>

<?php };?>

</div>           

<div class="col-md-6">
<!-- Banner list -->
<div class="text-right mb-2">
<a href="<?php echo base_url();?>/admin/banner-sliders?pm=banners&cm=banners&action=add-banner" class="btn btn-info btn-sm">Add Banner</a>
<a href="<?php echo base_url();?>/admin/banner-sliders?pm=banners&cm=banners&action=add-slide" class="btn btn-primary btn-sm">Add Slide</a>
</div>
<table class="table table-sm table-bordered table-striped">
<thead>
<tr>
<th>Name</th>
<th width="20">Status</th>
<th width="60">Action</th>
</tr>
</thead>
<tbody>
<?php 
if($bnrList){	
  echo $bnrList;
}else{ 
  echo '<tr><td colspan="5" align="center"> No records!</tr>';};
?>
</tbody>
</table>

<!--<table class="table table-sm table-bordered table-striped">
<thead>
<tr>
<th width="40">Image</th>
<th>Name</th>
<th width="20">Status</th>
<th width="20">Prod.</th>
<th width="60">Action</th>
</tr>
</thead>
<tbody>
<?php 
if($banners){
foreach($banners as $banner):	
?>
<tr>
<td>
<?php 
if(!empty($banner['slide_img_url'])){
echo '<img src="'.base_url().'/uploads/brands/'.$banner['slide_img_url'].'" id="ajaxImgUpload" alt="'.$banner['slide_img_url'].'" width="40" height="40">';
}else{
echo '<img src="'.base_url().'/uploads/brands/brand-thumbs/mini-thumb.jpg" id="ajaxImgUpload" alt="Brand thumbnail" width="40" height="40">';
}
?>
</td>
<td><?php echo $banner['slide_title']?></td>
<td align="center"><?php if($banner['active_status']==1){echo '<i class="fas fa-check text-success mt-2"></i>';}else{echo '<i class="fas fa-times text-danger mt-2"></i>';}?></td>
<td align="center"><?php echo $banner['slide_parent_title']?></td>
<td align="center">
<a href="<?php echo base_url();?>/admin/banner-sliders?pm=banners&action=edit&editid=<?=$banner['id'];?>" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
<a href="<?php echo base_url();?>/admin/banner-sliders?pm=banners&action=delete&delid=<?=$banner['id'];?>" class="text-danger mt-3" onClick="return confirm('Delete confirm?')"><i class="fas fa-trash text-danger mt-2"></i></a>
</td>
</tr>
<?php 
endforeach;
}else{ echo '<tr><td colspan="5" align="center"> No records!</tr>';};?>
</tbody>
</table>-->

</div>

</div>
</div>
</section>


<!-- page content end -->

<script>
function onFileUpload(input,id) {
  id = id || '#ajaxImgUpload';
  if (input.files && input.files[0]) {
	  var reader = new FileReader();
	  reader.onload = function (e) {
		  $(id).attr('src', e.target.result).width(150)
	  };
	  reader.readAsDataURL(input.files[0]);	  
  }
}
function setparentID(){
	var vals = $('#slide_parent_title option:selected').attr('pid');
	$('#slide_parent_id').val(vals);
	console.log(vals);
}
</script>

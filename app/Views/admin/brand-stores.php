<?php $session = session(); ?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0"><?php echo ucfirst($pagetitle);?></h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active"><?php echo ucfirst($pagetitle);?></li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->
<?php
if(isset($_GET['brandid'])){
  $brand_name = $edit['brand_name'];
  $brand_short_desc = $edit['brand_short_desc'];
  $brand_meta_title = $edit['brand_meta_title'];
  $brand_meta_keyword = $edit['brand_meta_keyword'];
  $brand_meta_desc = $edit['brand_meta_desc'];
  $brand_thumb = $edit['brand_thumb'];
  $active_status = $edit['active_status'];
  $brandid = $edit['brandid'];
}else{
  $brand_name = '';
  $brand_short_desc = '';
  $brand_meta_title = '';
  $brand_meta_keyword = '';
  $brand_meta_desc = '';
  $brand_thumb = '';
  $active_status = '';
  $brandid = '';
}
?>


<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-6">

<?php if(!empty($message)){echo $message;}?>
<div class="card card-primary card-outline">
<div class="card-body">
<div class="formFields position-relative">
<form name="adminfrm" id="adminfrm" method="post" enctype="multipart/form-data" action="<?php if(empty($brandid)){echo base_url().'/admin/brand-stores?pm=products&action=add';}else{
echo base_url().'/admin/brand-stores?pm=products&action=update';}?>" class="form-horizontal">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="brand_thumb" id="brand_thumb" value="<?=$brand_thumb;?>">
<input type="hidden" name="brandid" id="brandid" value="<?=$brandid;?>">
<input type="file" name="brandimg" id="brandimg" class="d-none" accept="image/*">

<div class="row">
<div class="col-sm-12">
<label for="brand_name" class="col-sm-12 col-form-label">Brand Store Name<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="brand_name" id="brand_name" placeholder="Brand name" value="<?=$brand_name;?>" required>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="brand_short_desc" class="col-sm-12 col-form-label">Store Description</label>
<textarea class="form-control" name="brand_short_desc" id="brand_short_desc" placeholder="Brand description"><?=$brand_short_desc;?></textarea>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="brand_meta_title" class="col-sm-12 col-form-label">Store Meta Title</label>
<input type="text" class="form-control" name="brand_meta_title" id="brand_meta_title" placeholder="meta title" value="<?=$brand_meta_title;?>">
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="brand_meta_keyword" class="col-sm-12 col-form-label">Store Meta Keywords</label>
<input type="text" class="form-control" name="brand_meta_keyword" id="brand_meta_keyword" placeholder="meta keywords" value="<?=$brand_meta_keyword;?>">
</div>
</div>

<div class="form-group row">
<div class="col-sm-12">
<label for="brand_meta_desc" class="col-sm-12 col-form-label">Store Meta Description</label>
<textarea class="form-control" name="brand_meta_desc" id="brand_meta_desc" placeholder="meta description"><?=$brand_meta_desc;?></textarea>
</div>
</div>

<div class="row">
<div class="col-sm-4"></div>

<div class="col-sm-8 text-right">
<div class="col-sm-12 py-4 my-2">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="active_status" id="active_status" value="1" <?php if(empty($brandid)){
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
if(!empty($brandid)){
	echo '<input type="submit" name="submit" class="btn btn-warning px-5" value="Update">';
}else{
	echo '<input type="submit" name="submit" class="btn btn-success px-5" value="Create">';
}
?>
</div>
</div>
</form>
</div>
<div class="Thumbnails position-absolute" style="bottom:20px;">
<div class="text-center mb-2" onclick="$('#brandimg').trigger('click'); return true;">
<?php 
if(!empty($edit['brand_thumb'])){
echo '<img src="'.base_url().'/uploads/brand-stores/'.$edit['brand_thumb'].'" id="ajaxImgUpload" alt="'.$edit['brand_thumb'].'" width="100" height="100">';
}else{
echo '<img src="'.base_url().'/uploads/brand-stores/mini-thumb.jpg" id="ajaxImgUpload" alt="Brand thumbnail" width="100" height="100">';
}
?>
</div>
</div>

</div>
</div>
</div>           

<div class="col-md-6">
<!-- Brand list -->
<table class="table table-sm table-bordered table-striped">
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
if($brands){
foreach($brands as $brand):	
?>
<tr>
<td>
<?php 
if(!empty($brand['brand_thumb'])){
echo '<img src="'.base_url().'/uploads/brand-stores/'.$brand['brand_thumb'].'" id="ajaxImgUpload" alt="'.$brand['brand_thumb'].'" width="40" height="40">';
}else{
echo '<img src="'.base_url().'/uploads/brands-stores/mini-thumb.jpg" id="ajaxImgUpload" alt="Brand thumbnail" width="40" height="40">';
}
?>
</td>
<td><?php echo $brand['brand_name']?></td>
<td align="center"><?php if($brand['active_status']==1){echo '<i class="fas fa-check text-success mt-2"></i>';}else{echo '<i class="fas fa-times text-danger mt-2"></i>';}?></td>
<td align="center"><?php echo $brand['brand_product_count']?></td>
<td align="center">
<a href="<?php echo base_url();?>/admin/brand-stores?pm=products&action=edit&brandid=<?=$brand['brandid'];?>" class="text-info mr-2 mt-3"><i class="fas fa-edit mt-2"></i></a>
<a href="<?php echo base_url();?>/admin/brand-stores?pm=products&action=delete&brandid=<?=$brand['brandid'];?>" class="text-danger mt-3" onClick="return confirm('Delete confirm?')"><i class="fas fa-trash text-danger mt-2"></i></a>
</td>
</tr>
<?php 
endforeach;
}else{ echo '<tr><td colspan="5" align="center"> No records!</tr>';};?>
</tbody>
</table>
</div>

</div>
</div>
</section>

<!-- page content end -->
<script type="text/javascript">
$(document).ready(function(){
var _URL = window.URL || window.webkitURL;
$(document).on('change','#brandimg' , function(){    
  var file, img;
  if ((file = this.files[0])) {
	  img = new Image();
	  img.onload = function () {
		  if(this.width != 150 || this.height != 150){
			  alert('Incorrect Image Size! required 150x150px');
			  $('#brandimg').val('');
		  }else{
			  if (file){
				let reader = new FileReader();
				reader.onload = function(event){
				  $('#ajaxImgUpload').attr("src",event.target.result);
				}
				reader.readAsDataURL(file);
			  };				  
		  }
	  };
	  img.src = _URL.createObjectURL(file);
  }
});  
});
</script>
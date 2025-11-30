<?php $session = session();?>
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
if(isset($_GET['catid'])){
  $cat_name = $edit['cat_name'];
  $cat_parent = $edit['cat_parent'];
  $cat_short_desc = $edit['cat_short_desc'];
  $cat_meta_title = $edit['cat_meta_title'];
  $cat_meta_keyword = $edit['cat_meta_keyword'];
  $cat_meta_desc = $edit['cat_meta_desc'];
  $cat_thumb = $edit['cat_thumb'];
  $active_status = $edit['active_status'];
  $catid = $edit['catid'];
}else{
  $cat_name = '';
  $cat_parent = '';
  $cat_short_desc = '';
  $cat_meta_title = '';
  $cat_meta_keyword = '';
  $cat_meta_desc = '';
  $cat_thumb = '';
  $active_status = '';
  $catid = '';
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
<form name="adminfrm" id="adminfrm" method="post" action="<?php if(empty($catid)){echo base_url().'/admin/product-category?pm=products&action=add';}else{echo base_url().'/admin/product-category?pm=products&action=update';}?>" class="form-horizontal">

<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="cat_thumb" id="cat_thumb" value="<?=$cat_thumb;?>">
<input type="hidden" name="catid" id="catid" value="<?=$catid;?>">


<div class="row">
<div class="col-sm-12">
<label for="cat_name" class="col-sm-12 col-form-label">Category Name<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="cat_name" id="cat_name" placeholder="category name" value="<?=$cat_name;?>" required>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="cat_short_desc" class="col-sm-12 col-form-label">Category Description</label>
<textarea class="form-control" name="cat_short_desc" id="cat_short_desc" placeholder="category description"><?=$cat_short_desc;?></textarea>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="cat_meta_title" class="col-sm-12 col-form-label">Category Meta Title</label>
<input type="text" class="form-control" name="cat_meta_title" id="cat_meta_title" placeholder="meta title" value="<?=$cat_meta_title;?>">
</div>
</div>

<div class="row">
<div class="col-sm-12">
<label for="cat_meta_keyword" class="col-sm-12 col-form-label">Category Meta Keywords</label>
<input type="text" class="form-control" name="cat_meta_keyword" id="cat_meta_keyword" placeholder="meta keywords" value="<?=$cat_meta_keyword;?>">
</div>
</div>

<div class="form-group row">
<div class="col-sm-12">
<label for="cat_meta_desc" class="col-sm-12 col-form-label">Category Meta Description</label>
<textarea class="form-control" name="cat_meta_desc" id="cat_meta_desc" placeholder="meta description"><?=$cat_meta_desc;?></textarea>
</div>
</div>

<div class="form-group row">
<div class="col-sm-12">
<label for="cat_parent" class="col-sm-12 col-form-label">Parent Category</label>
<select class="form-control" name="cat_parent" id="cat_parent">
<?php
if(empty($cat_parent)){
	echo '<option value="0" selected>Select parent pategory</option>';
};
if($parent_categories){
	foreach($parent_categories as $parents):
	   if($parents['catid'] == $cat_parent){$selected = 'selected';}else{$selected='';}
	   echo '<option value="'.$parents['catid'].'" '.$selected.'>'.$parents['cat_name'].'</option>';
	endforeach;
}
?>
</select>
</div>
</div>


<div class="row">
<div class="col-sm-4"></div>
<div class="col-sm-8 text-right">
<div class="col-sm-12 py-4 my-2">
<div class="form-check">
<?php if(empty($catid)){
echo '<input class="form-check-input" type="checkbox" name="active_status" id="active_status" value="1" checked><label class="form-check-label">Active</label>';
}else{
if($active_status == 1){
     echo '<input class="form-check-input" type="checkbox" name="active_status" id="active_status" value="1" checked><label class="form-check-label">Active</label>';
}else{
	echo '<input class="form-check-input" type="checkbox" name="active_status" id="active_status" value="1"><label class="form-check-label">InActive</label>';
}
}?>
</div>
</div>
<button type="reset" class="btn btn-info">Reset</button>
<?php
if(!empty($catid)){
	echo '<input type="submit" name="submit" id="btnupdate" class="btn btn-warning px-5" value="Update">';
}else{
	echo '<input type="submit" name="submit" id="btnadd" class="btn btn-success px-5" value="Create">';
}
?>
</div>
</div>
</form>
</div>
<div class="Thumbnails position-absolute" style="bottom:0;">
<div class="text-center mb-2" onclick="$('#file').trigger('click'); return true;" style="cursor:pointer">
<?php 
if(!empty($edit['cat_thumb'])){
echo '<img src="'.base_url().'/uploads/categories/'.$edit['cat_thumb'].'" id="ajaxImgUpload" alt="'.$edit['cat_thumb'].'" width="100" height="100">';
}else{
echo '<img src="'.base_url().'/uploads/categories/category-thumbs/mini-thumb.jpg" id="ajaxImgUpload" alt="category thumbnail" width="100" height="100">';
}
?>
</div>
<form method="post" id="upload_image_form" enctype="multipart/form-data">
<input type="file" name="file" id="file" class="d-none" onchange="onFileUpload(this);" accept="image/*">
<button type="button" onclick="$('#file').trigger('click'); return true;" class="btn btn-sm uploadBtn"><b>Add Thumbnail</b></button>
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="upload_dir" id="upload_dir" value="categories"/> 
</form>
<div id="alertMessage" class="callout callout-success rounded-0" style="display: none"><span id="alertMsg"></span></div>
</div>

</div>
</div>
</div>           

<div class="col-md-6">
<!-- category list -->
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
if($categoryList){
	echo $categoryList;
}else{ echo '<tr><td colspan="5" align="center"> No records!</tr>';};?>
</tbody>
</table>
</div>

</div>
</div>
</section>

<!-- page content end -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="application/javascript">
function onFileUpload(input, id) {
  id = id || '#ajaxImgUpload';
  if (input.files && input.files[0]) {
	  var reader = new FileReader();
	  reader.onload = function (e) {
		  $(id).attr('src', e.target.result).width(100)
	  };
	  reader.readAsDataURL(input.files[0]);
	  $('#upload_image_form').submit();
  }
};
$(document).ready(function(){	
$('#upload_image_form').on('submit', function (e) {
  $('.uploadBtn').html('Uploading ...');
  $('.uploadBtn').prop('Disabled');
  var upload_dir = $('#upload_dir').val();
  e.preventDefault();
  if ($('#file').val() == '') {
	  alert("Choose File");
	  $('.uploadBtn').html('Upload');
	  $('.uploadBtn').prop('enabled');
	  document.getElementById("upload_image_form").reset();
  } else {
	  $.ajax({
		  url: "<?php echo base_url(); ?>/admin/upload",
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
				  $('#ajaxImgUpload').attr('src', '<?php echo base_url();?>/uploads/'+upload_dir+'/'+res.data);
				  $('#cat_thumb').val(res.data);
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
			  $('.uploadBtn').html('Add Thumbnail');
			  $('.uploadBtn').prop('Enabled');
			  document.getElementById("upload_image_form").reset();
		  }
	  });
  }
});
/* *** add/edit form *** */

});
</script>
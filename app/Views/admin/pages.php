<?php 
$session = session();
$listtype = $_GET['listtype'];
$action = $_GET['action'];
?>
<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/plugins/summernote/summernote-bs4.min.css"> 
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0"><?php echo ucfirst($listtype);?></h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active"><?php echo ucfirst($listtype);?></li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->

<?php if($action == 'list'){?>

<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-10"></div>
<div class="col-md-2 mb-2">
<a href="<?php echo base_url();?>/admin/pages?pm=pages&action=add-new&listtype=<?=$listtype;?>" class="btn btn-primary btn-block rounded-0"><i class="fas fa-edit"></i> Create New</a>
</div>
<div class="col-md-12">
<div class="card rounded-0">
<div class="card-header bg-dark rounded-0">
<h3 class="card-title"><strong><?php echo ucfirst($listtype);?> List</strong></h3>
</div>
<div class="card-body p-0">
<?php echo $message; ?>
<div class="table-responsive">
<table class="table table-sm">
<thead>
<tr>
<th>Title</th>
<th>Created date</th>
<th>Comment</th>
<th>Is Home </th>
<th>Author</th>
<th>Status </th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php
if($pages){ 
foreach($pages as $page):
?>
<tr>
<td><?=$page['page_title'];?></td>
<td>
<?php if(!empty($page['date_created'])){ 
$date=date_create($page['date_created']);
echo date_format($date,"d M Y h:i A");
}else{ echo '---';}?>
</td>
<td><?php if($page['comment_status']==1){ echo '<span class="text-success">Allowed</span>';}else{ echo '<span class="text-danger">Not Allowed</span>';}?></td>
<td><?php if($page['is_home']==1){ echo '<span class="text-success">Home</span>';}else{ echo '---';}?></td>
<td><?=ucfirst($page['page_author']);?></td>
<td align="center" width="80">
<?php if($page['active_status']==1){ 
    echo '<i class="far fa-check-circle text-success mt-3"></i>';
}else{
	echo '<i class="far fa-times-circle text-danger mt-3"></i>';
}?>
</td>
<td width="130">
<a href="<?php echo base_url();?>/admin/pages?pm=pages&action=edit-<?=$listtype;?>&listtype=<?=$listtype;?>&id=<?=$page['id'];?>" class="btn btn-app float-left m-1 p-2 admin-icon-button"><i class="fas fa-edit"></i></a>
<a href="<?php echo base_url();?>/admin/pages?pm=pages&action=trash-<?=$listtype;?>&listtype=<?=$listtype;?>&id=<?=$page['id'];?>" class="btn btn-app float-right m-1 p-2 admin-icon-button" onClick="return confirm('Delete selected <?=$listtype;?>?')"><i class="fas fa-trash text-danger"></i></a>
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

if($viewtype == 'add-new' || $viewtype == 'edit-page' || $viewtype == 'edit-post'){
	
if($viewtype == 'edit-page' || $viewtype == 'edit-post'){

  $page_type = $page['page_type'];
  $page_title = $page['page_title'];
  $page_content = $page['page_content'];
  $page_cat = $page['page_cat'];
  $page_meta_title = $page['page_meta_title'];
  $page_meta_slug = $page['page_meta_slug'];  
  $page_meta_keyword = $page['page_meta_keyword'];
  $page_meta_description = $page['page_meta_description'];
  $page_funcs = $page['page_funcs'];
  $page_css = $page['page_css'];
  $page_author = $page['page_author'];
  $page_feature_image = $page['page_feature_image'];
  $page_slider = $page['page_slider'];
  $date_created = $page['date_created'];
  $comment_status = $page['comment_status'];
  $is_home = $page['is_home'];
  $active_status = $page['active_status'];
  $id = $page['id'];
	
}else{
	
  $page_type = '';
  $page_title = '';
  $page_content = '';
  $page_cat = '';
  $page_meta_title = '';
  $page_meta_slug = '';  
  $page_meta_keyword = '';
  $page_meta_description = '';
  $page_funcs = '';
  $page_css = '';
  $page_author = '';
  $page_feature_image = '';
  $page_slider = '';
  $date_created = '';
  $comment_status = '';
  $is_home = '';
  $active_status = '';
  $id = '';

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
    if(!empty($page_feature_image)){
        echo '<img src="'.base_url().'/uploads/images/'.$page_feature_image.'" id="ajaxImgUpload" class="img-fluid">';
    }else{
       echo '<img src="'.base_url().'/assets/imgs/default-feature-img.jpg" id="ajaxImgUpload" class="img-fluid">';
    }
    ?>
    </div>
    <input type="file" name="file" id="file" class="d-none" onchange="onFileUpload(this);" accept="image/*">
    <button type="button" onclick="$('#file').trigger('click'); return true;" class="btn btn-primary btn-block btn-sm uploadBtn"><b>Add Feature Image</b></button>
    <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
    <input type="hidden" name="upload_dir" value="images"/>    
    </form>
    </div>
    <div id="alertMessage" class="callout callout-success rounded-0 py-2" style="display: none">
    <span id="alertMsg"></span>
    </div>
    </div>    
  
       
</div>

<div class="col-md-9">

<?php if(!empty($message)){echo $message;}?>

<form name="adminfrm" id="adminfrm" method="post" action="<?php if(empty($id)){echo base_url().'/admin/pages?pm=pages&action=add-new&listtype='.$listtype;}else{echo base_url().'/admin/pages?pm=pages&action=edit-page&listtype='.$listtype.'&id='.$id;}?>" class="form-horizontal">

  <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
  <input type="hidden" name="page_feature_image" id="page_feature_image" value="<?=$page_feature_image;?>">
  <input type="hidden" name="page_type" id="page_type" value="<?=$listtype;?>">
  
  
  <div class="card card-success card-outline">
  <div class="card-header p-2">
  <ul class="nav nav-pills">
  <li class="nav-item"><a class="active" href="#settings" data-toggle="tab">
  <?php if(!empty($id)){echo '<strong><i class="fas fa-file-signature text-info"></i> Edit</strong>';}else{echo '<strong><i class="fas fa-file-signature text-primary"></i> Add new</strong>';}?>
  </a></li>
  </ul>
  </div>
  <div class="card-body">
  <div class="tab-content">
  <div class="active tab-pane" id="settings">  
  
  <div class="form-group row">
  <label for="page_title" class="col-sm-12 col-form-label"><?=$listtype;?> Title<span class="text-danger">*</span></label>
  <div class="col-sm-12">
  <input type="text" class="form-control" name="page_title" id="page_title" placeholder="page title/page name" value="<?=$page_title;?>" required>
  </div>
  </div> 
  
  <div class="form-group row">
  <label for="page_content" class="col-sm-12 col-form-label"><?=$listtype;?> Content</label>
  <div class="col-sm-12">
  <textarea class="form-control" name="page_content" id="page_content"><?=$page_content;?></textarea>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="page_cat" class="col-sm-12 col-form-label"><?=$listtype;?> Category</label>
  <div class="col-sm-12">
  <select class="form-control" name="page_cat" id="page_cat">
       <option  selected="selected"><?=$page_cat;?></option>
       <option value="All Toys">All Toys</option>
       <option value="Popular Toys">Popular Toys</option>
       <option value="Toys & Games">Toys & Games</option>
       <option value="Rideon & Cycles">Rideon & Cycles</option>
       <option value="Sports & Outdoor">Sports & Outdoor</option>
       <option value="Baby Gear & Utility">Baby Gear & Utility</option>
       <option value="School & Travel">School & Travel</option>
       <option value="Gadgets">Gadgets</option>
       <option value="Nursery Rhymes">Nursery Rhymes</option> 
  </select>
  </div>
  </div>
  
  <div class="form-group row">
  <label for="page_meta_title" class="col-sm-12 col-form-label">Meta Title</label>
  <div class="col-sm-12">
  <input type="text" class="form-control" name="page_meta_title" id="page_meta_title" value="<?=$page_meta_title;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="page_meta_slug" class="col-sm-12 col-form-label">Meta Slug</label>
  <div class="col-sm-12">
  <input type="text" class="form-control" name="page_meta_slug" id="page_meta_slug" value="<?=$page_meta_slug;?>">
  </div>
  </div>
    
  
  <div class="form-group row">
  <label for="page_meta_keyword" class="col-sm-12 col-form-label">Meta Keywords</label>
  <div class="col-sm-12">
  <input type="text" class="form-control" name="page_meta_keyword" id="page_meta_keyword" value="<?=$page_meta_keyword;?>">
  </div>
  </div>
  
  <div class="form-group row">
  <label for="page_meta_description" class="col-sm-12 col-form-label">Meta Description</label>
  <div class="col-sm-12">
  <input type="text" class="form-control" name="page_meta_description" id="page_meta_description" value="<?=$page_meta_description;?>">
  </div>
  </div> 
  
  <div class="form-group row">
  <label for="page_css" class="col-sm-12 col-form-label">Custom CSS</label>  
  <div class="col-sm-12">
  <textarea class="form-control border border-warning" name="page_css" id="page_css" contenteditable="true"><?=$page_css;?></textarea>
  </div>
  </div>    
  
  <div class="form-group row">
  <label for="page_funcs" class="col-sm-12 col-form-label">Developer. Function</label>  
  <div class="col-sm-12">
  <textarea class="form-control border border-danger" name="page_funcs" id="page_funcs" contenteditable="true"><?=$page_funcs;?></textarea>
  </div>
  </div>
   

  <div class="form-group row">
  <div class="col-sm-12">
  
  <div class="row">
  
   <div class="col-sm-3">
      <p><strong>Select Page Slider</strong></p>    
      <?php	
      echo '<select name="page_slider" id="page_slider" class="form-control">';
      
      if(!empty($page_slider)){
          echo '<option value="">Select Page Sliders</option>';
      }else{
          echo '<option value="" selected>Select Page Sliders</option>';
      }	
      if($sliders):	
          foreach($sliders as $slider):
            if($slider['id'] == $page_slider){$selected = 'selected';}else{$selected = '';}
            echo '<option value="'.$slider['id'].'" '.$selected.'>'.$slider['slide_title'].'</option>';
          endforeach;	
      endif;
      
      echo '</select>';    
      ?> 
      <p><a href="<?=base_url();?>/admin/banner-sliders?pm=banners&cm=banners&action=add-banner" target="_blank"><small><i class="nav-icon fas fa-images"></i> create new</small></a></p>  
  </div>
  
  <div class="col-sm-3">
  <p><strong>Enable Comment</strong></p>
  <div class="form-check">
  <input class="form-check-input" type="checkbox" name="comment_status" id="comment_status" value="1" <?php if($comment_status==1){echo 'checked';}?>>
  <label class="form-check-label">Comment Enabled</label>
  </div>
  </div>
  
  
  <div class="col-sm-3">
  <p><strong>Mark Homepage</strong></p>
  <div class="form-check">
  <input class="form-check-input" type="checkbox" name="is_home" id="is_home" value="1" <?php if($is_home==1){echo 'checked';}?>>
  <label class="form-check-label">Home page</label>
  </div> 
  </div>
  
<div class="col-sm-3">
<p><strong>Active/Inactiv</strong></p>
  <div class="form-check">
  <input class="form-check-input" type="checkbox" name="active_status" id="active_status" value="1" <?php if(empty($id)){
	  echo 'checked';
	  }elseif($active_status==1){
		  echo 'checked';
		  }?>>
  <label class="form-check-label">Active</label>
  </div>
  </div>  
  
  </div>
  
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
  if(!empty($id)){
	  echo '<input type="submit" name="submit" class="btn btn-warning px-5" value="Update">
	  <input type="hidden" name="id" value="'.$id.'">';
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
					  $('#ajaxImgUpload').attr('src', '<?php echo base_url();?>/uploads/images/'+res.data);
					  $('#page_feature_image').val(res.data);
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
				  $('.uploadBtn').html('Add Feature Image');
				  $('.uploadBtn').prop('Enabled');
				  document.getElementById("upload_image_form").reset();
			  }
		  });
	  }
  });
});
</script>

<?php };?>
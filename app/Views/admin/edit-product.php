<?php $session = session();?>
<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/plugins/summernote/summernote-bs4.min.css">
<style type="text/css">
html,body{ width:100%; height:100%}.globalLoader{ position:fixed !important}
.note-editor.note-airframe .note-editing-area, .note-editor.note-frame .note-editing-area{ min-height:200px}
p{ margin-bottom:5px !important}
.loading-subs{ background-image:url(<?php echo base_url();?>/assets/imgs/icons/progressbar.gif); background-repeat:no-repeat; background-position:center left;padding: 0px 20px 5px 20px;font-size: 13px;color: #767575;position: absolute;top: 50px;margin-left: 10px; display:none;}
#subcategories_list {border: solid 1px #CCC;min-height: 36px;padding: 5px; max-height:150px; overflow:auto;width:100%;}
::-webkit-scrollbar{ width: 6px;}
::-webkit-scrollbar-track{ -webkit-box-shadow: inset 0 0 3px rgba(0,0,0,0.3);}
::-webkit-scrollbar-thumb{ background-color: darkgrey; outline: 1px solid slategrey;}
.uploaded{ padding:5px 0; overflow:auto; width:100%; height:130px; margin-top:10px}
.Imgsn{ width: 100px; height: 100px; margin: 0 10px 10px 0; overflow: hidden; position: relative; float: left;}
.removeLast {position: absolute;right: 5px; top: 5px;font-size: 28px; cursor: pointer; color: red;line-height: 0;}
#mycustDrop{ background-image:url(<?php echo base_url();?>/assets/imgs/drag-file.png); background-position:center; background-repeat:no-repeat;border: solid 1px #CCC;
    height: 220px; cursor:pointer; overflow:auto}
#mycustDrop img { width: 120px; height: 150px;}
#mycustDrop div {float: left; margin: 5px;}
.gen_btn{
	width: 100%;
    height: 38px;
    background: #17a2b8;
    color: #fff;
    border: 1px solid #ccc;
    border-radius: 5px;
	cursor: pointer;
    font-weight: 600;
}
</style> 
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
<form method="post" enctype="multipart/form-data" name="prodForm" id="prodForm" action="<?php echo base_url();?>/admin/product?action=updateproduct">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="pid" id="pid" value="<?=$edit['pid'];?>">
<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">
<div class="pmessage" id="pmessage"></div>
<div class="card p-3 rounded-0 mb-4">

<div class="row">
<div class="col-md-12">
<strong><i class="fas fa-images"></i> Upload Product</strong>
<hr>
</div>
</div>

<div class="row">
<div class="col-md-12"><p><i class="far fa-lightbulb text-warning"></i> Product upload tips here.</p></div>
<div class="col-md-4">
<strong>Product Photos</strong> <span class="badge badge-info">Required</span>
<div class="py-2"><small>
<p>The image format is .jpg, .gif, .png and a minimum size of 300x300 pixels (for optimal images use a minimum size of 700x700 pixels).</p>
<p>Select product photos or drag and drop up to 5 photos at once here. include minimum 3 attractive photos to make the product more attractive to buyers.</p></small>
</div>
</div>
<div class="col-md-8">
<div class="text-center p-3 position-relative" style="border-radius:7px" id="mycustDrop"></div>

<div class="uploaded">
<?php 
if(!empty($edit['product_images'])){	
$images = explode(',', $edit['product_images']);
$i = 1;
foreach($images as $image){ $i++;
    
  echo '<div class="Imgsn" id="dv'.$i.'">';?>
  <a class="removeLast" onClick="removeOld('<?=$image?>','dv<?=$i?>');"><i class="fas fa-times-circle"></i></a>
  <?php echo '<img data-dz-thumbnail="" alt="'.$image.'" src="'.base_url().'/uploads/products/icons/'.$image.'">
  </div>';
    
}
};
?>    
</div>

</div>

<div class="col-md-4">
<strong>Product Video</strong>
<div class="py-2"><small>
<p>Add a video so that buyers are more interested in your product</p>
</small>
</div>
</div>
<div class="col-md-8">
<input type="hidden" name="product_images" id="product_images" value="<?=$edit['product_images'];?>">
<input type="text" name="product_video" id="product_video" class="btn btn-light m-3" style="border: solid 1px #CCC; border-radius:7px" placeholder="+ Add Video URL" value="<?=$edit['product_video'];?>">
</div>
</div>

<div class="row pt-2">
<div class="col-md-12">
<strong><i class="far fa-list-alt"></i> Product Information</strong> <span class="badge badge-info">Required</span>
<hr>
</div>

<div class="col-md-5">
<p>Product Code</p>
<input type="text" class="form-control rounded-0" name="product_code" id="product_code" value="<?=$edit['product_code'];?>" readonly>
</div>
<div class="col-md-7">
<p>Gender</p>
<input type="hidden" name="gender" id="gender">

<div class="row gender-group">
<div class="col-md-4">
<input type="button" class="btn btn-block genders <?php if($edit['gender']=='Boys'){echo 'btn-info';}?>" name="genders" style="border: solid 1px #CCC; border-radius:7px" value="Boys" onClick="setgen(this.value);"></div>
<div class="col-md-4">
<input type="button" class="btn btn-block genders <?php if($edit['gender']=='Girls'){echo 'btn-info';}?>" name="genders" style="border: solid 1px #CCC; border-radius:7px" value="Girls" onClick="setgen(this.value);"></div>
<div class="col-md-4">
<input type="button" class="btn btn-block genders <?php if($edit['gender']=='Unisex'){echo 'btn-info';}?>" name="genders" style="border: solid 1px #CCC; border-radius:7px" value="Unisex" onClick="setgen(this.value);"></div>
</div>
</div>


<div class="col-md-6 pt-3">
<p>Product Name</p>
<input type="text" class="form-control rounded-0" name="product_name" id="product_name" required value="<?=$edit['product_name'];?>">
</div>
<div class="col-md-6 pt-3">
<p>Short Description <small>(Sub text)</small></p>
<input type="text" class="form-control rounded-0" name="product_sub_text" id="product_sub_text" value="<?=$edit['product_sub_text'];?>">
</div>


<div class="col-md-6 pt-3">
<p>Category</p>
<select type="text" class="form-control rounded-0" name="main_categories" id="main_categories" onChange="getSubcategories(this.value);">
<?php
if($categories){
foreach($categories as $category):	
$mancid = explode(',', $edit['product_categories'])[0];	
if($category['catid'] == $mancid){ $selected = 'selected'; }else{$selected = '';}
echo '<option class="'.$category['cat_slug'].'" value="'.$category['catid'].'" '.$selected.'>'.$category['cat_name'].'</option>';
endforeach;	
}
?>
</select>
</div>
<div class="col-md-6 pt-3 position-relative">
<div class="loading-subs">getting categories list ...</div>
<p>Sub Category</p>
<select id="subcategories_list" name="subcategories_list">
</select>
</div>


<div class="col-md-12 pt-3">
<p>Customized Product Name</p>
<input type="text" class="form-control rounded-0" name="cus_product_name" id="cus_product_name" value="<?=$edit['cus_product_name'];?>" required>
</div>
<div class="col-md-3 pt-3">
<input type="text" onClick="generate_url();" class="gen_btn text-center" value="Generate URL" />
</div>
<div class="col-md-9 pt-3">
<input type="text" class="form-control" name="gnurl" id="gnurl" value="<?=$edit['gnurl'];?>" readonly/>
</div>


<div class="col-md-4 pt-3">
<p>Maximum Retail Price <strong>(MRP INR)</strong></p>
<input type="number" class="form-control rounded-0" name="product_price" id="product_price" required value="<?=$edit['product_price'];?>">
</div>
<div class="col-md-4 pt-3">
<p>Discount(%)</p>
<input type="number" class="form-control rounded-0" name="discounts" id="discounts" onKeyUp="calculateDiscount(this.value);" value="<?=$edit['discounts'];?>">
</div>
<div class="col-md-4 pt-3">
<p>Sale Price</p>
<input type="number" class="form-control rounded-0" name="sale_price" id="sale_price" value="<?=$edit['sale_price'];?>">
</div>

</div>

<div class="row p-2">
<div class="col-sm-12">
<label for="product_name" class="col-sm-12 col-form-label">Product Description</label>
<textarea class="form-control" name="product_desc" id="product_desc" placeholder="Product description"><?=$edit['product_desc'];?></textarea>
</div>
</div>

<div class="row pt-2">
<div class="col-sm-12">
<label for="product_name" class="col-sm-12 col-form-label">Key Features</label>
<textarea class="form-control" name="key_features" id="key_features" placeholder="Product description"><?=$edit['key_features'];?></textarea>
</div>
</div>

<div class="row pt-2">
<div class="col-sm-6 pt-3">
<p>Meta Title</p>
<input type="text" class="form-control" name="meta_title" id="meta_title" value="<?=$edit['meta_title'];?>">

<div class="pt-3">
<p>Meta Keywords</p>
<input type="text" class="form-control" name="meta_keywords" id="meta_keywords" value="<?=$edit['meta_keywords'];?>">
</div>
</div>

<div class="col-sm-6 pt-3">
<p>Meta Description</p>
<textarea name="meta_description" rows="4" class="form-control" id="meta_description"><?=$edit['meta_description'];?></textarea>
</div>
</div>

<!--  --  -->

<div class="row pt-4">
<div class="col-md-12">
<strong><i class="far fa-list-alt"></i> General Info</strong>
<hr>
</div>
</div>

<div class="row pt-2">
<div class="col-sm-6 mb-4">
<select name="product_brand" class="form-control" id="product_brand">
<?php
if(!empty($edit['product_brand'])){
	echo '<option value="'.$edit['product_brand'].'" selected>'.$edit['product_brand'].'</option>';
}else{
	echo '<option value="" selected>Select brand</option>';
}
if($brands){
foreach($brands as $brand):
echo '<option value="'.$brand['brand_name'].'">'.$brand['brand_name'].'</option>';
endforeach;	
};?>
</select>
</div>
<div class="col-sm-6 mb-4">
<input type="number" name="available_stock" class="form-control" id="available_stock" placeholder="No. of stock available" value="<?=$edit['available_stock'];?>">
</div>
<div class="col-sm-6 mb-4">
<select name="age_group" class="form-control" id="age_group">
<?php
if(!empty($edit['age_group'])){
	echo '<option value="'.$edit['age_group'].'" selected>'.$edit['age_group'].'</option>';
}else{
	echo '<option value="" selected>Age</option>';
};
?>
<option value="0-18 Months">0-18 Months</option>
<option value="18-36 Months">18-36 Months</option>
<option value="3-5 Years">3-5 Years</option>
<option value="5-7 Years">5-7 Years</option>
<option value="7-9 Years">7-9 Years</option>
<option value="9-12 Years">9-12 Years</option>
<option value="12+ Years">12+ Years</option>
</select>
</div>
<div class="col-sm-3 mb-4">
<select name="delivery_condition" class="form-control" id="delivery_condition">
<option value="New" <?php if($edit['delivery_condition'] == 'New'){echo 'selected';}?>>New</option>
<option value="Furnished" <?php if($edit['delivery_condition'] == 'Furnished'){echo 'selected';}?>>Furnished</option>
</select>
</div>
<div class="col-sm-3 mb-4">
<select name="product_status" class="form-control" id="product_status">
<option value="1" <?php if($edit['product_status'] == 1){echo 'selected';}?>>Publish</option>
<option value="2" <?php if($edit['product_status'] == 2){echo 'selected';}?>>Draft</option>
</select>
</div>
</div>


<!--  --  -->


<div class="row pt-4">
<div class="col-md-12">
<strong><i class="far fa-list-alt"></i> Specifications</strong> <span class="badge badge-info">Required</span>
<hr>
</div>
</div>


<div class="row pt-4">
<div class="col-md-3">
Product Size<br><small class="text-info">Enter the product size and weight</small>
</div>
<div class="col-md-9">
<div class="row">
<div class="col-md-3">

<div class="input-group">
<input type="text" class="form-control" aria-label="Length" placeholder="Length" name="prod_length" id="prod_length" value="<?=$edit['prod_length'];?>">
<div class="input-group-append">
<span class="input-group-text">cm</span>
</div>
</div>

</div>
<div class="col-md-3">

<div class="input-group">
<input type="text" class="form-control" aria-label="Width" placeholder="Width" name="prod_width" id="prod_width" value="<?=$edit['prod_width'];?>">
<div class="input-group-append">
<span class="input-group-text">cm</span>
</div>
</div>

</div>
<div class="col-md-3">

<div class="input-group">
<input type="text" class="form-control" aria-label="Height" placeholder="Height" name="prod_height" id="prod_height" value="<?=$edit['prod_height'];?>">
<div class="input-group-append">
<span class="input-group-text">cm</span>
</div>
</div>

</div>
<div class="col-md-3">

<div class="input-group">
<input type="text" class="form-control" aria-label="Weight" placeholder="Weight" name="prod_weight" id="prod_weight" value="<?=$edit['prod_weight'];?>">
<div class="input-group-append">
<select class="btn btn-secondary" name="weight_option" style="width:100px">
<option value="g" <?php if($edit['weight_option'] == 'g'){echo 'selected';}?>>gram(g)</option>
<option value="kg" <?php if($edit['weight_option'] == 'kg'){echo 'selected';}?>>kilogram(kg)</option>
</select>
</div>
</div>

</div>
</div>
</div>

<div class="col-md-3 pt-3">
<p>Color</p>
<select name="product_color" class="form-control" id="product_color">
<option value="<?=$edit['product_color'];?>" selected><?=$edit['product_color'];?></option>
<option value="Red">Red</option>
<option value="Green">Green</option>
<option value="Blue">Blue</option>
<option value="White">White</option>
<option value="Yellow">Yellow</option>
<option value="Orange">Orange</option>
<option value="Brown">Brown</option>
<option value="Black">Black</option>
<option value="Beige">Beige</option>
<option value="Purple">Purple</option>
<option value="Maroon">Maroon</option>
<option value="Cream">Cream</option>
<option value="Multicolor">Multicolor</option>
</select>
</div>
<div class="col-md-3 pt-3">
<p>Material</p>
<input type="text" name="product_matetial" class="form-control" id="product_matetial" placeholder="wood,steel etc" value="<?=$edit['product_matetial'];?>">
</div>
<div class="col-md-3 pt-3">
<p>No. of Componet</p>
<input type="text" name="product_no_component" class="form-control" id="product_no_component" value="<?=$edit['product_no_component'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Net Qty</p>
<input type="text" name="product_qty" class="form-control" id="product_qty" value="<?=$edit['product_qty'];?>">
</div>

<div class="col-md-6 pt-3">
<p>Content Inside</p>
<input type="text" name="product_content_inside" class="form-control" id="product_content_inside" value="<?=$edit['product_content_inside'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Myfirstoys Exclusive</p>
<table width="120">
<tr>
<td><input type="radio" name="is_exclusive" value="Yes" id="RadioGroup1_0" <?php if($edit['is_exclusive'] == 'Yes'){echo 'checked';}?>>  Yes</td>
<td><input type="radio" name="is_exclusive" value="No" id="RadioGroup1_1" <?php if($edit['is_exclusive'] == 'No'){echo 'checked';}?>>  No</td>
</tr>
</table>
</div>
<div class="col-md-3 pt-3">
<p>Best Seller</p>
<table width="120">
<tr>
<td><input type="radio" name="best_seller" value="Yes" id="RadioGroup1_0" <?php if($edit['best_seller'] == 'Yes'){echo 'checked';}?>>  Yes</td>
<td><input type="radio" name="best_seller" value="No" id="RadioGroup1_1" <?php if($edit['best_seller'] == 'No'){echo 'checked';}?>>  No</td>
</tr>
</table>
</div>

<div class="col-md-3 pt-3">
<p>Battery Required</p>

No <label class="switch">
  <input type="checkbox" name="battery_required" id="battery_required" value="1" <?php if($edit['battery_required'] == 1){echo 'checked';}?>>
  <span class="slider round"></span>
</label> Yes

</div>
<div class="col-md-3 pt-3">
<p>Type of Battery</p>
<input type="text" name="battery_type" class="form-control" id="battery_type" value="<?=$edit['battery_type'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Batteries Included</p>
<input type="text" name="batteries_included" class="form-control" id="batteries_included" value="<?=$edit['batteries_included'];?>">
</div>
<div class="col-md-3 pt-3">
<p>No. of Battery</p>
<input type="text" name="no_of_battery" class="form-control" id="no_of_battery" value="<?=$edit['no_of_battery'];?>">
</div>

<div class="col-md-3 pt-3">
<p>Assembly Required</p>
<input type="text" name="assembly_required" class="form-control" id="assembly_required" value="<?=$edit['assembly_required'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Washable/Unwashable</p>
<input type="text" name="washable" class="form-control" id="washable" value="<?=$edit['washable'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Charger Included</p>
<input type="text" name="charger_included" class="form-control" id="charger_included" value="<?=$edit['charger_included'];?>">
</div>

</div>


<!--  --  -->


<div class="row pt-4">
<div class="col-md-12">
<strong><i class="far fa-list-alt"></i> Other Information</strong> <span class="badge badge-info">Required</span>
<hr>
</div>
</div>

<div class="row">
<div class="col-md-4 pt-3">
<p>Style Code</p>
<input type="text" name="style_code" class="form-control" id="style_code" value="<?=$edit['style_code'];?>">
</div>
<div class="col-md-4 pt-3">
<p>Country of Origin</p>
<input type="text" name="country_of_origin" class="form-control" id="country_of_origin" value="<?=$edit['country_of_origin'];?>">
</div>
<div class="col-md-4 pt-3">
<p>Commodity Name</p>
<input type="text" name="commodity_name" class="form-control" id="commodity_name" value="<?=$edit['commodity_name'];?>">
</div>

<div class="col-md-6 pt-3">
<p>Care Instructions</p>
<input type="text" name="care_instructions" class="form-control" id="care_instructions" value="<?=$edit['care_instructions'];?>">
</div>
<div class="col-md-6 pt-3">
<p>Safety Warning Text</p>
<input type="text" name="safety_warning" class="form-control" id="safety_warning" value="<?=$edit['safety_warning'];?>">
</div>

<div class="col-md-3 pt-3">
<p>Marketed By</p>
<input type="text" name="marketed_by" class="form-control" id="marketed_by" value="<?=$edit['marketed_by'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Manufacturer Name</p>
<input type="text" name="manufacturer" class="form-control" id="manufacturer" value="<?=$edit['manufacturer'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Vendor Group</p>
<input type="text" name="vendor_group" class="form-control" id="vendor_group" value="<?=$edit['vendor_group'];?>">
</div>
<div class="col-md-3 pt-3">
<p>Manufacturing Date</p>
<input type="date" name="manufacturing_date" class="form-control" id="manufacturing_date" value="<?=$edit['manufacturing_date'];?>">
</div>

<div class="col-md-12 pt-3">
<p>Customer Care Address</p>
<input type="text" name="customer_care_address" class="form-control" id="customer_care_address" value="<?=$edit['customer_care_address'];?>">
</div>

<div class="col-md-12 pt-3">
<p>Manufacturer Address</p>
<input type="text" name="manufacturer_address" class="form-control" id="manufacturer_address" value="<?=$edit['manufacturer_address'];?>">
</div>

<div class="col-md-12 pt-3">
<p>Importer Address</p>
<input type="text" name="importer_address" class="form-control" id="importer_address" value="<?=$edit['importer_address'];?>">
</div>

<div class="col-md-12 pt-3">
<p>Marketer Address</p>
<input type="text" name="marketer_address" class="form-control" id="marketer_address" value="<?=$edit['marketer_address'];?>">
</div>

</div>


<div class="row pt-4">
<div class="col-md-8 mx-auto">
<div class="row">
<div class="col-md-4">
<input type="reset" name="reset" id="reset" class="btn btn-light btn-block border border-secondary" value="Cancel">
</div>
<div class="col-md-4">
<input type="button" name="previewNsave" id="previewNsave" class="btn btn-light btn-block border border-secondary" value="Preview & Save Product">
</div>
<div class="col-md-4">
<input type="submit" name="saveprod" id="saveprod" class="btn btn-info btn-block" value="Save">
</div>
</div>
</div>
</div>


</div>
</div>
</div>
</div>
</section>
</form>

<form method="post" name="uploadprodImages" id="uploadprodImages" enctype="multipart/form-data">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="file" name="imageSelecter[]" id="imageSelecter" multiple="multiple" class="d-none" accept="image/gif,image/png,image/jpg,image/jpeg,image/webp">
</form>

<!-- page content end -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>    
<script src="<?php echo base_url();?>/assets/admin/dropzone.js"></script>

<script type="text/javascript">
function generate_url(){	

  var base_url = '<?php echo base_url();?>';
  var pname = $('#cus_product_name').val();
 // alert(pname);
  var cname  = $('#main_categories').children(":selected").attr("class");
  var subcname  = $('#subcategories_list').children(":selected").attr("class");
  var slash = "/";
 // var pname = $('#product_name').val();
  var pname = encodeURIComponent(window.btoa(pname));
  if(pname == "" || pname == null){ alert('Enter customized product name!'); }else if(cname == "" || cname == null){ alert('Select category');}   else{	 
  $.ajax({
	  url: base_url+'/admin/managemenus?action=get_menu_slug&newslug='+pname,
	  type: "GET",
	  success: function(slug){	  
		  var nurl = slug;	  
		  //$('#'+str).val(nurl);	
		  //alert(nurl);
		  var finalurl = base_url+slash+'products'+slash+subcname+slash+nurl;
		  $('#gnurl').val(finalurl);
	  },
	  error: function() {	console.log('something went wrong, slug not created!');	}	  
	  });  
  }
 //var finalurl = nurl+slash+cname+slash+subcname;
  //alert(finalurl);
}


function calculateDiscount(discont) {	
  var price= $('#product_price').val();
  var discounts= discont;
  var sale_price= 0;   
  numberOfMembers = Number(document.prodForm.value);
  discounts = Number(document.prodForm.discounts.value);
  sale_price=price - ( price*discounts/100 );
  if(discounts > 0){document.prodForm.discounts.value=discounts.toFixed(0);}else{document.prodForm.discounts.value='';}
  if(discounts > 0){ document.prodForm.sale_price.value=sale_price.toFixed(0);}else{document.prodForm.sale_price.value='';}
};

function getSubcategories(vals){
  $('.loading-subs').show();
  $.ajax({
  url: '<?php echo base_url();?>/admin/product?action=getsubcats&mcat='+vals,
  type: "GET",
  success: function(data){ 
    $('.loading-subs').hide();
	$('#subcategories_list').html(data);	
	var catids = '<?=$edit['product_categories'];?>'; console.log(catids);
	if(catids != ""){	
	  
	// var catVal = (this.value); console.log(catVal);
	$('#subcategories_list option').each(function(index) {	  
    var str = catids;
    var substr = str.split(',');
	console.log(substr[1]);
    if (substr[1] == $(this).attr('value')) {
        $(this).attr('selected','selected');		  
	  }
    });
    
	}	
  },
  error: function() {$('.loading-subs').hide(); console.log('something went wrong, child categories not loaded!');	}	  
  });
};

function setgen(vals){ $('#gender').val(vals);};
function removeOld(imgs, dvs){
  $("#"+dvs).remove();
  var lastImgs = $("#product_images").val();
  var arr = [];
  var str_array = lastImgs.split(',');
  for(var i = 0; i < str_array.length; i++) {
	str_array[i] = str_array[i].replace(/^\s*/, "").replace(/\s*$/, "");
	if( str_array[i] !== imgs){
	 arr.push( str_array[i] );
	}
  }	
  $('#product_images').val(arr.join(","));
  console.log('new:' + arr.join(","));
}

function handleFileSelect(event) {  
if (window.File && window.FileList && window.FileReader) {
	  var files = event.target.files;
	  var output = document.getElementById("mycustDrop");
	  output.innerHTML = "";
	  for (var i = 0; i < files.length; i++) {
		  var file = files[i];
		  //Only pics
		  if (!file.type.match('image')) continue;
		  var picReader = new FileReader();
		  picReader.addEventListener("load", function (event) {
			  var picFile = event.target;
			  //console.log(picFile);
			  var div = document.createElement("div");
			  div.innerHTML = "<img class='thumbnail' src='" + picFile.result + "'" + "title='" + file.name + "'/>";
			  output.insertBefore(div, null);
		  });
		  picReader.readAsDataURL(file);
	  }
  } else {
	  console.log("Your browser does not support File API");
  }  
};
document.getElementById('imageSelecter').addEventListener('change', handleFileSelect, false);


$(document).ready(function(){	
  
  $('#mycustDrop').click(function(e) {
      $('#imageSelecter').click();
  });
  
  // check if categories added already
  var mcats = $('#main_categories').val();
  if (mcats.value !== "") {
    getSubcategories(mcats);	
  }
  
  var isChecked = $('input[name="battery_required"]:checked').length > 0;
  if(isChecked === false ){
	  $('#battery_type').attr('disabled',true);
	  $('#batteries_included').attr('disabled',true);
	  $('#no_of_battery').attr('disabled',true);
  };
  
  $('#battery_required').on('click', function(){	  
	  if( $('#battery_type').attr('disabled') == 'disabled'){ $('#battery_type').attr('disabled',false); }else{ $('#battery_type').attr('disabled',true);}
	  if( $('#batteries_included').attr('disabled') == 'disabled'){ $('#batteries_included').attr('disabled',false); }else{ $('#batteries_included').attr('disabled',true);}
	  if( $('#no_of_battery').attr('disabled') == 'disabled'){ $('#no_of_battery').attr('disabled',false); }else{ $('#no_of_battery').attr('disabled',true);} 
  });
  
  $('.gender-group').on('click', '.genders', function() {	
	$('.gender-group div input').removeClass('btn-info');
	$(this).addClass('btn-info');
  });	
				 
$("#savennew").on("click",function (){
	  
	  if( document.getElementById("imageSelecter").files.length == 0 ){
	   	  alert('Add minimum one product image!');
	  }else{
		  if( document.getElementById("product_images").value == "" ){
		      $('.globalLoader').show();
	          $("#uploadprodImages").submit();
		  }else{
			  $("#prodForm").submit();
		  }
	  }
  });
  $("#saveprod").on("click",function (){
	  if( document.getElementById("imageSelecter").files.length == 0 ){
		  //alert('Add minimum one product image!');
	  }else{	  
	      if( document.getElementById("product_images").value == "" ){
		      $('.globalLoader').show();
	          $("#uploadprodImages").submit();
		  }else{
			  $("#prodForm").submit();
		  }
	  }
  });
  
  $("#uploadprodImages").submit(function(e){
	  e.preventDefault();
	  $.ajax({
	  url: '<?php echo base_url();?>/admin/product?action=uploadproductimages',
	  type: "POST",
	  data: new FormData(this),
	  processData: false,
	  contentType: false,
	  cache: false,
	  async: false,
	  dataType: 'json',
	  success: function(data){
		  $('.globalLoader').hide();
		  $('#product_images').val(data.result);
		  $('.txt_csrf').val(data.token);
		  $("#prodForm").submit();
		  //console.log(data);
	  },
	  error: function(xhr, status, error) {
		$('.globalLoader').hide();
		var err = eval("(" + xhr.responseText + ")");
		alert(err.Message);
		setTimeout(function(){ window.location.reload();}, 3000);
	  }	  
	  });  
  });  
  
  /* post product data */
  $("#prodForm").submit(function(e){
  e.preventDefault();
  var product_name = $('#product_name').val();
  var product_code = $('#product_code').val();
  var product_price = $('#product_price').val();
  
  if(product_code == "" || product_code == null){	
	  alert("Enter product code!");
  }else if(product_name == "" || product_name == null){
	  alert("Enter product name!");
  }else if(product_price == "" || product_price == null){
	  alert("Enter product price!");
  }else{
	console.log('processing');
	var form = $(this);
	$.ajax({
	url: '<?php echo base_url();?>/admin/product?action=updateproduct',
	type: "POST",
	dataType: 'json',
	data: form.serialize(),
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('html, body').animate({scrollTop:0}, 'slow');
		$('#reset').click();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ window.location.reload(true); }, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  }
  });
     
});
</script>
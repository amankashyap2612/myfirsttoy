<?php $session = session();?>
<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/plugins/summernote/summernote-bs4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/dropzone.css" type="text/css">
<style>.removeItem {position: absolute;top: 46px; right: 10px;z-index: 1; cursor: pointer;}
label{ margin-bottom:5px}
.sdropBox {border: dashed 2px #CCC; overflow:hidden; height: 100px; cursor: pointer;background-image:url(<?php echo base_url();?>/assets/imgs/drag-file.png); background-position:center; background-repeat:no-repeat;text-align:center;}
.sdropBox img{height:100px; width:auto;}
.pmessage { width: 25%; background: #b9f3e8; padding: 9px; text-align: left; position: fixed; top: 0; right: 0; z-index: 9999;box-shadow: 5px 0px 5px #ccc;display:none;}
#imgOnebl19,#imgThreebl19{ background-image:url(<?php echo base_url();?>/assets/imgs/icons/file-322x155.jpg)}
#imgTwobl19{ background-image:url(<?php echo base_url();?>/assets/imgs/icons/file-382x155.jpg)}
label:not(.form-check-label):not(.custom-file-label) { font-weight: 400 !important;}
.form-control{border-radius:0;}
.fileselector{border: dashed 1px #CCC;margin-right: 30px;cursor:pointer; width:92%; text-align:center;}
.imgthumbnail { border: dashed 1px #CCC;margin-right: 30px;height: 35px;text-align: center;	position:relative;line-height: 30px; cursor:pointer}
.imgthumbnail img{ height:30px}
#blockThreeItems .imgthumbnail:after { content: "Upload image (250x250px)"; color: #979393; font-size: 14px;}
#blockFourItems .imgthumbnail:after { content: "Upload image (250x380px)"; color: #979393; font-size: 14px;}
#blockFiveItems .imgthumbnail:after { content: "Upload image (180x180px)"; color: #979393; font-size: 14px;}
#blockFifteenItems .imgthumbnail:after, #blockSixteenItems .imgthumbnail:after, #blockSeventeenItems .imgthumbnail:after, #blockEighteenItems .imgthumbnail:after, #blockTwelveItems .imgthumbnail:after, #blockElevenItems .imgthumbnail:after, #blockTenItems .imgthumbnail:after, #blockEightItems .imgthumbnail:after, #blockSeven1Items .imgthumbnail:after, #blockSeven2Items .imgthumbnail:after { content: "Upload image (250x250px)"; color: #979393; font-size: 14px;}
#blockThirteenItems .imgthumbnail,#blockForteenItems .imgthumbnail{ font-size:13px; line-height:13px}
#blockThirteenItems .imgthumbnail, #blockForteenItems .imgthumbnail{ background-image:url(<?php echo base_url();?>/assets/imgs/icons/file-250x250.jpg); background-size:cover;}
.added_bnrs{ width:100px; height:50px; cursor:pointer; position:relative; float:left;}
.added_bnrs:hover .delBnr{ display:block;}
.delBnr{ width:100%; height:100%; background-color:#251313b0; position:absolute; top:0; right:0; bottom:0; left:0; margin:auto; z-index:2; display:none;}
.delBnr:before {content: "X";font-size: 34px;padding-left: 40px;color: red;}
.itemTumb { width: 30px;height: 30px; position: absolute; right: 10px; top: 32px; overflow:hidden}
.itemTumb img{width: 30px;height: 30px;}
#brandLists img, #sportStoresList img,#gadgetStoreList img,#brandtStoresList img { margin: 5px; height: 75px;}
.buildBnr{ cursor:pointer; position:relative} .buildBnr img{ width:100%; height:100%}
.buildBnr:after { content: "400x250px"; text-align: center; margin: 60px auto; display: block;position: absolute; top: 0; left: 0;right: 0; bottom: 0;z-index: -1;}
</style> 
<?php
if(isset($_GET['panel'])){
	$pnlid = $_GET['panel'];
	echo '<script>$(document).ready(function(){ $("#'.$pnlid.'").addClass("show") });</script>';
};
?>
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Homepage Settings</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Homepage Settings</li>
</ol>
</div>
</div>
</div>
</div>

<!-- page content start -->

<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">
      
<div class="card card-primary card-outline">
<div class="card-body">

<div class="row">
<div class="col-md-12">
<strong><i class="fas fa-images"></i> Upload Banners</strong>
<hr>
</div>
</div>
<div class="row mb-4">
<div class="col-md-4">
<strong>Slide Photos</strong> <span class="badge badge-info">Required</span>
<div class="py-2"><small>
<p>The image format is .jpg, .gif, .png and a minimum size of 1920x600 pixels.<br>
<p>Select slide photos or drag and drop up here. include minimum 3 attractive slides to make the website more attractive to buyers.</p></small>
<p class="text-danger bnrCounter" style="display:none"><small><i class="fas fa-info-circle"></i> Upload minimum 3 banners!</small></p>
<!-- added banners -->
<div class="addedBnrs" id="addedBnrs">
<?php
if($bnrs){	
	$banners = explode(',',$bnrs['block_content']);
	foreach($banners as $banner){		
		echo '<div class="mr-2 mb-2 added_bnrs">
		<div class="delBnr" id="'.base64_encode($banner).'" onClick="removebnr(this.id);"></div>
		<img src="'.base_url().'/uploads/home/'.$banner.'" width="100" height="50">
		</div>';		
	}
}
?>
<input type="hidden" name="added_bnrs" id="added_bnrs" value="<?=$bnrs['block_content'];?>">
</div>
<!-- added banners -->
</div>
</div>
<div class="col-md-8">
<div class="dropzone dz-clickable text-center p-3 position-relative" style="border-radius:7px" id="myDrop">
</div>
</div>
<div class="col-md-12 text-right mt-3">
<input type="button" class="btn btn-sm btn-info" id="savebnrs" value="Save Banners">
</div>
</div>
<div id="accordion">
<!-- block one -->

<?php $jsonObjs = json_decode( $sec_one['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingOne">
<h5 class="mb-0"><a name="sectionOne" id="sectionOne"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseOne#sectionOne';">First Section </button>
</h5>
</div>
<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
<div class="card-body">

<form method="post" name="frmOne" id="frmOne" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmOne">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="row">
<div class="col-md-6">
<div class="input-group">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">H1 Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Title" aria-label="Block Title" aria-describedby="basic-addon1" name="block_heading" required="required" value="<?=$jsonObjs[0]['block_heading']?>">
</div>
</div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" value="Add New Row" onclick="addRows('blockOneItems');"></div>
</div>

<div id="blockOneItems" class="pt-3">
<?php echo $blockItems;?>
</div>

<div class="row pt-3 pb-2">
<div class="col-md-12 text-info mb-3"><div class="border border-top-0 border-info border-left-0 border-right-0"><strong>Button Links</strong></div></div>
<div class="col-md-3"><label>Button 1 Heading</label><input type="text" name="button_one_title" class="form-control" value="<?=$jsonObjs[0]['button_one_title']?>" required="required"></div>
<div class="col-md-3"><label>URL (Button 1)</label><input type="text" name="button_one_url" class="form-control" value="<?=$jsonObjs[0]['button_one_url']?>"></div>
<div class="col-md-3"><label>Button 2 Heading</label><input type="text" name="button_two_title" class="form-control" value="<?=$jsonObjs[0]['button_two_title']?>" required="required"></div>
<div class="col-md-3"><label>URL (Button 2)</label><input type="text" name="button_two_url" class="form-control" value="<?=$jsonObjs[0]['button_two_url']?>"></div>
</div>

<div class="row pt-3">
<div class="col-md-4">
<strong>First Banner</strong>
<div class="py-2"><small><p>The image format is .jpg, .gif, .png and size of 1280x300 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox" id="seasonBanner_img_one"><img src="<?=base_url();?>/uploads/home/<?=$jsonObjs[0]['seasonBannerOne']?>" height="100"></div>
<input type="file" name="seasonBannerOne" id="seasonBannerOne" class="d-none">
</div>
</div>

<div class="row pt-3">
<div class="col-md-4">
<strong>Second Banner</strong> <span class="badge badge-info">Required</span>
<div class="py-2"><small><p>The image format is .jpg, .gif, .png and size of 1280x750 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox" id="seasonBanner_img"><img src="<?=base_url();?>/uploads/home/<?=$jsonObjs[0]['seasonBanner']?>" height="100"></div>
<input type="file" name="seasonBanner" id="seasonBanner" class="d-none">
</div>
</div>
<div class="row pt-2">
<div class="col-md-3 pt-2"><label>Button On Banner</label><input type="text" name="button_title" class="form-control" value="<?=$jsonObjs[0]['button_title']?>"></div>
<div class="col-md-3 pt-2"><label>URL#</label><input type="text" name="button_url" class="form-control" value="<?=$jsonObjs[0]['button_url']?>"></div>
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>

</div>
</div>
</div>

<!-- block three -->
<?php $blkTwo = json_decode( $sec_two['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingThree">
<h5 class="mb-0"><a name="sectionThree" id="sectionThree"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseThree#sectionThree';">Second Section</button>
</h5>
</div>
<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmTree" id="frmTree" enctype="multipart/form-data">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="row pt-3">
<div class="col-md-6 pt-2"><label>H2 Heading</label><input type="text" name="age_title" class="form-control" value="<?=$blkTwo[0]['age_title']?>" required="required"></div>
<div class="col-md-6 pt-2"><label>Sub Heading</label><input type="text" name="age_sub_title" class="form-control" value="<?=$blkTwo[0]['age_sub_title']?>" required="required"></div>
</div>
<div class="row pt-2">
<div class="col-md-6 pt-2"><label>Heading After Age Block</label><input type="text" name="season_assentials_title" class="form-control" value="<?=$blkTwo[0]['season_assentials_title']?>" required="required"></div>
<div class="col-md-6 pt-2"><label>Sub Heading</label><input type="text" name="season_assentials_sub_title" class="form-control" value="<?=$blkTwo[0]['season_assentials_sub_title']?>" required="required"></div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addprodRows('blockThreeItems');" value="Add New Row"></div>
</div>
<div id="blockThreeItems" class="pt-1">

<?php
$i = 0;
foreach($blkTwo as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-3"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-3"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-3"><input type="number" name="disCount[]" class="form-control" placeholder="Discount%" required="required" value="<?=$rows['disCount'];?>"></div>
<div class="col-md-3">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockThreeItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockThreeItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>


<!-- block four -->
<?php $blkFour = json_decode( $sec_four['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingFour">
<h5 class="mb-0"><a name="sectionFour" id="sectionFour"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseFour#sectionFour';">Third Section</button>
</h5>
</div>
<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmFour" id="frmFour" enctype="multipart/form-data">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="row pt-2">
<div class="col-md-6 pt-2"><label>H3 Heading</label><input type="text" name="outwear_edit_title" class="form-control" value="<?=$blkFour[0]['outwear_edit_title']?>" required="required"></div>
<div class="col-md-6 pt-2"><label>Sub Heading</label><input type="text" name="outwear_edit_sub_title" class="form-control" value="<?=$blkFour[0]['outwear_edit_sub_title']?>" required="required"></div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addprodRowss('blockFourItems');" value="Add New Row"></div>
</div>
<div id="blockFourItems" class="pt-1">

<?php
$i = 0;
foreach($blkFour as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-3"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-3"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-3"><input type="number" name="disCount[]" class="form-control" placeholder="Discount%" required="required" value="<?=$rows['disCount'];?>"></div>
<div class="col-md-3">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockFourItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="290" id="blockFourItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>


<!-- block five -->
<?php $blkFive = json_decode( $sec_five['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingFive">
<h5 class="mb-0"><a name="sectionFive" id="sectionFive"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseFive" aria-expanded="true" aria-controls="collapseFive" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseFive#sectionFive';">Forth Section</button>
</h5>
</div>
<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmFive" id="frmFive" enctype="multipart/form-data">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-2">
<div class="col-md-6 pt-2"><label>H3 Heading</label><input type="text" name="assentials_title" class="form-control" value="<?=$blkFive[0]['assentials_title']?>" required="required"></div>
<div class="col-md-6 pt-2"><label>Sub Heading</label><input type="text" name="assentials_sub_title" class="form-control" value="<?=$blkFive[0]['assentials_sub_title']?>" required="required"></div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addprodRowsss('blockFiveItems');" value="Add New Row"></div>
</div>
<div id="blockFiveItems" class="pt-1">

<?php
$i = 0;
foreach($blkFive as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-3"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-3"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-3"><input type="number" name="disCount[]" class="form-control" placeholder="Discount%" required="required" value="<?=$rows['disCount'];?>"></div>
<div class="col-md-3">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockFiveItems<?=$i;?>">
<div class="imgthumbnail" sizesh="180" sizesv="180" id="blockFiveItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row pt-4 mt-4">
<div class="col-md-4">
<strong>Shop by brand</strong> <span class="badge badge-info">Required</span>
<div class="py-2"><small><p>Select brands by clicking to display brands in this section.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox" id="brandLists"></div>
<input type="hidden" name="shopby_brand" id="shopby_brand">
</div>
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>


<!-- block six -->


<!-- block seven/fifth -->
<?php $blkSeven = json_decode( $sec_seven['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingSeven">
<h5 class="mb-0"><a name="sectionSeven" id="sectionSeven"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="true" aria-controls="collapseSeven" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseSeven#sectionSeven';">Fifth Section</button>
</h5>
</div>
<div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmSeven" id="frmSeven" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmSeven">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="row pt-3">
<div class="col-md-4">
<strong>Daily Care Assentials</strong> <span class="badge badge-info">Required</span>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x250.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="dailyCare_img"><img src="<?=base_url();?>/uploads/home/<?=$blkSeven[0]['dailyCarebanner']?>" height="100"></div>
<input type="file" name="dailyCarebanner" id="dailyCarebanner" class="d-none">
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkSeven[0]['bnrUrl']?>" required="required">
</div>
</div>

<div class="row pt-3">
<div class="col-md-6">
<label><strong>1st Section Heading</strong></label><input type="text" name="block_one_title" class="form-control" placeholder="title" value="<?=$blkSeven[0]['block_one_title']?>" required="required">
</div>
</div>
<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockSeven1Items');" value="Add New Row"></div>
</div>

<div id="blockSeven1Items" class="pt-1">
<?php
$i = 0;
foreach($blkSeven as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockSeven1Items<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockSeven1Items<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>
</div>

<div class="row pt-3">
<div class="col-md-6">
<label><strong>2nd Section Heading</strong></label><input type="text" name="block_two_title" class="form-control" placeholder="block heading" value="<?=$blkSeven[0]['block_two_title']?>" required="required">
</div>
</div>
<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRowss('blockSeven2Items');" value="Add New Row"></div>
</div>
<?php $blkSevenTwo = json_decode( $sec_seven_two['block_content'],true );?>
<div id="blockSeven2Items" class="pt-1">

<?php
$s = 0;
foreach($blkSevenTwo as $rows):
$s++;
?>
<div class="row position-relative pt-2">
<?php if($s > 1){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodNames[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodNames'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrls[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrls'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImgs[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImgs'];?>" id="imgblockSeven2Items<?=$s;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockSeven2Items<?=$s;?>"><?php if(!empty($rows['prodImgs'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImgs'].'">';}?></div>
</div>
</div>
	
<?php endforeach; ?>
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>


<!-- block eight/sixth -->
<?php $blkEight = json_decode( $sec_eight['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingEight">
<h5 class="mb-0"><a name="sectionEight" id="sectionEight"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseEight" aria-expanded="true" aria-controls="collapseEight" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseEight#sectionEight';">Sixth Section</button>
</h5>
</div>
<div id="collapseEight" class="collapse" aria-labelledby="headingEight" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmEight" id="frmEight" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmEight">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Feeding & Kids Foods</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="feedingBnr"><img src="<?=base_url();?>/uploads/home/<?=$blkEight[0]['FeedingBanner']?>" height="100"></div>
<input type="file" name="FeedingBanner" id="FeedingBanner" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkEight[0]['block_title']?>">
</div>
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkEight[0]['bnrUrl']?>" required="required">
</div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockEightItems');" value="Add New Row"></div>
</div>
<div id="blockEightItems" class="pt-1">
<?php
$i = 0;
foreach($blkEight as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockEightItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockEightItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>


<!-- block ten/Seventh -->
<?php $blkTen = json_decode( $sec_ten['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingTen">
<h5 class="mb-0"><a name="sectionTen" id="sectionTen"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseTen" aria-expanded="true" aria-controls="collapseTen" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseTen#sectionTen';">Seventh Section</button>
</h5>
</div>
<div id="collapseTen" class="collapse" aria-labelledby="headingTen" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmTen" id="frmTen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmTen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Toys</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="toysBanner_img"><img src="<?=base_url();?>/uploads/home/<?=$blkTen[0]['toysBanner']?>" height="100"></div>
<input type="file" name="toysBanner" id="toysBanner" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkTen[0]['block_title']?>">
</div>
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkTen[0]['bnrUrl']?>" required="required">
</div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockTenItems');" value="Add New Row"></div>
</div>
<div id="blockTenItems" class="pt-1">
<?php
$i = 0;
foreach($blkTen as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockTenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockTenItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>
</div>

<div class="row pt-3">
<div class="col-md-12"><label><strong>Button</strong></label></div>
<div class="col-md-4">
<input type="text" name="btnText" class="form-control" placeholder="View All" value="<?=$blkTen[0]['btnText']?>" required="required">
</div>
<div class="col-md-4">
<input type="text" name="btnUrl" class="form-control" placeholder="URL" value="<?=$blkTen[0]['btnUrl']?>" required="required">
</div>
</div>

<div class="row pt-4 mt-2">
<div class="col-md-4">
<strong>Brand Stores</strong> <span class="badge badge-info">Required</span>
<div class="py-2"><small><p>Select brand stores by clicking to display brand stores in this section.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox storesApp" id="brandtStoresList"></div>
<input type="hidden" name="brandtStores" id="brandtStores" class="d-none" value="<?=$blkTen[0]['brandtStores']?>">
</div>
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>
</div>
</div>
</div>


<!-- block Eleven/Eigth -->
<?php $blkEleven = json_decode( $sec_eleven['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingEleven">
<h5 class="mb-0"><a name="sectionEleven" id="sectionEleven"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseEleven" aria-expanded="true" aria-controls="collapseEleven" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseEleven#sectionEleven';">Eigth Section</button>
</h5>
</div>
<div id="collapseEleven" class="collapse" aria-labelledby="headingEleven" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmEleven" id="frmEleven" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmEleven">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Gear Activity</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="gearBanner_img"><img src="<?=base_url();?>/uploads/home/<?=$blkEleven[0]['gearBanner']?>" height="100"></div>
<input type="file" name="gearBanner" id="gearBanner" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkEleven[0]['block_title']?>">
</div>
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkEleven[0]['bnrUrl']?>" required="required">
</div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockElevenItems');" value="Add New Row"></div>
</div>
<div id="blockElevenItems" class="pt-1">
<?php
$i = 0;
foreach($blkEleven as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockElevenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockElevenItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>
</div>
</div>
</div>


<!-- Block Twelve/ninth -->
<?php $blkTwelve = json_decode( $sec_twelve['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="headingTwelve">
<h5 class="mb-0"><a name="sectionTwelve" id="sectionTwelve"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapseTwelve" aria-expanded="true" aria-controls="collapseTwelve" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapseTwelve#sectionTwelve';">Ninth Section</button>
</h5>
</div>
<div id="collapseTwelve" class="collapse" aria-labelledby="headingTwelve" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmTwelve" id="frmTwelve" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmTwelve">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Build Your Library</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="libraryBanner_img"><img src="<?=base_url();?>/uploads/home/<?=$blkTwelve[0]['libraryBanner']?>" height="100"></div>
<input type="file" name="libraryBanner" id="libraryBanner" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkTwelve[0]['block_title']?>">
</div>
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkTwelve[0]['bnrUrl']?>" required="required">
</div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockTwelveItems');" value="Add New Row"></div>
</div>
<div id="blockTwelveItems" class="pt-1">

<?php
$i = 0;
foreach($blkTwelve as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockTwelveItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockTwelveItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row my-3 pt-3">
<div class="col-md-1"><strong>Button</strong></div>
<div class="col-md-6"><input type="text" name="buttonTitle" class="form-control" placeholder="View All" value="<?=$blkTwelve[0]['buttonTitle']?>" required="required"></div>
<div class="col-md-5"><input type="text" name="buttonUrl" class="form-control" placeholder="Url" value="<?=$blkTwelve[0]['buttonUrl']?>" required="required"></div>
</div>


<div class="row my-3 pt-3">

<div class="col-md-4">
<strong>Board Books</strong>
<div style="border:dashed 1px #666; width:100%; height:150px;margin-bottom:15px" class="buildBnr" id="buildBnr1_img">
<img src="<?=base_url();?>/uploads/home/<?=$blkTwelve[0]['bnr1Img']?>">
</div>
<input type="file" name="buildBnr1" id="buildBnr1" class="d-none">
<p>Image Url <input type="text" name="bnr1Url" class="form-control" placeholder="Url" value="<?=$blkTwelve[0]['bnr1Url']?>" required="required"></p>
</div>
<div class="col-md-4">
<strong>Pregnancy & Parenting Books</strong>
<div style="border:dashed 1px #666; width:100%; height:150px;margin-bottom:15px" class="buildBnr" id="buildBnr2_img">
<img src="<?=base_url();?>/uploads/home/<?=$blkTwelve[0]['bnr2Img']?>">
</div>
<input type="file" name="buildBnr2" id="buildBnr2" class="d-none">
<p>Image Url <input type="text" name="bnr2Url" class="form-control" placeholder="Url" value="<?=$blkTwelve[0]['bnr2Url']?>" required="required"></p>
</div>
<div class="col-md-4">
<strong>Reading & Learning Books</strong>
<div style="border:dashed 1px #666; width:100%; height:150px;margin-bottom:15px" class="buildBnr" id="buildBnr3_img">
<img src="<?=base_url();?>/uploads/home/<?=$blkTwelve[0]['bnr3Img']?>">
</div>
<input type="file" name="buildBnr3" id="buildBnr3" class="d-none">
<p>Image Url <input type="text" name="bnr3Url" class="form-control" placeholder="Url" value="<?=$blkTwelve[0]['bnr3Url']?>" required="required"></p>
</div>

</div>


<hr>

<div class="row pt-3">
<div class="col-md-3"><strong>Authors</strong><div class="py-2"><small><p>Add Authors name and url to dispaly here.</p></small></div></div>
<div class="col-md-9">

<div class="py-2 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addAuthRows('AuthorsItems');" value="Add New Row"></div>

<div id="AuthorsItems" class="pt-1">

<?php
$blkAuthors = json_decode( $sec_authors['block_content'],true);

if($blkAuthors){
$i = 0;
foreach($blkAuthors as $rows):
$i++;
?>
<div class="row position-relative pt-2">
<?php if($i > 1){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-6"><input type="text" name="authors[]" class="form-control" placeholder="Author name" required="required" value="<?=$rows['authors'];?>"></div>
<div class="col-md-6"><input type="text" name="authUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['authUrl'];?>"></div>
</div>
	
<?php
endforeach;
};
?>

</div>

</div>
</div>
<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>
</div>
</div>
</div>

<div class="row pt-3">
<div class="col-md-6">


<!-- block 13/10 -->
<?php $blkThirteen = json_decode( $sec_thirteen['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="heading13">
<h5 class="mb-0"><a name="section13" id="section13"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapse13" aria-expanded="true" aria-controls="collapse13" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapse13#section13';">Tenth Section</button>
</h5>
</div>
<div id="collapse13" class="collapse" aria-labelledby="heading13" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmThirteen" id="frmThirteen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmThirteen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Sports</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 650x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="bnrsport_img"><img src="<?=base_url();?>/uploads/home/<?=$blkThirteen[0]['bnrsport']?>" height="100"></div>
<input type="file" name="bnrsport" id="bnrsport" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkThirteen[0]['block_title']?>">
</div>
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkThirteen[0]['bnrUrl']?>" required="required">
</div>
</div>


<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockThirteenItems');" value="Add New Row"></div>
</div>
<div id="blockThirteenItems" class="pt-1">

<?php
$i = 0;
foreach($blkThirteen as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockThirteenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockThirteenItems<?=$i;?>" data-text="Enter text here"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>


<div class="row">
<div class="col-md-12 pt-3">Button</div>
<div class="col-md-6"><input type="text" name="btnTxt" class="form-control" placeholder="Text" required="required" value="<?=$blkThirteen[0]['btnTxt'];?>"></div>
<div class="col-md-6"><input type="text" name="btnUrl" class="form-control" placeholder="Url" required="required" value="<?=$blkThirteen[0]['btnUrl'];?>"></div>
</div>


<div class="col-md-12 py-3">
<label><strong>Brand Store</strong></label>
<div class="pb-2"><small><p>Select related brand stores for this section.</p></small></div>
<div class="sdropBox mb-3 storesApp" id="sportStoresList"></div>
<input type="hidden" name="sportStores" id="sportStores" class="d-none" value="<?=$blkThirteen[0]['sportStores'];?>">
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>


</div>
<div class="col-md-6">

<!-- block 14/11 -->
<?php $blkForteen = json_decode( $sec_forteen['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="heading14">
<h5 class="mb-0"><a name="section14" id="section14"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapse14" aria-expanded="true" aria-controls="collapse14" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapse14#section14';">Eleventh Section</button>
</h5>
</div>
<div id="collapse14" class="collapse" aria-labelledby="heading14" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmForteen" id="frmForteen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmForteen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Gadgets</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 650x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="bnrgadget_img"><img src="<?=base_url();?>/uploads/home/<?=$blkForteen[0]['bnrgadget']?>" height="100"></div>
<input type="file" name="bnrgadget" id="bnrgadget" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkForteen[0]['block_title']?>">
</div>
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkForteen[0]['bnrUrl']?>" required="required">
</div>
</div>


<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockForteenItems');" value="Add New Row"></div>
</div>
<div id="blockForteenItems" class="pt-1">

<?php
$i = 0;
foreach($blkForteen as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockForteenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockForteenItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row">
<div class="col-md-12 pt-3">Button</div>
<div class="col-md-6"><input type="text" name="btnTxt" class="form-control" placeholder="Text" required="required" value="<?=$blkForteen[0]['btnTxt'];?>"></div>
<div class="col-md-6"><input type="text" name="btnUrl" class="form-control" placeholder="Url" required="required" value="<?=$blkForteen[0]['btnUrl'];?>"></div>
</div>

<div class="col-md-12 py-3">
<label><strong>Brand Store</strong></label>
<div class="pb-2"><small><p>Select related brand stores for this section.</p></small></div>
<div class="sdropBox mb-3 storesApp" id="gadgetStoreList"></div>
<input type="hidden" name="gadgetStore" id="gadgetStore" class="d-none" value="<?=$blkForteen[0]['gadgetStore'];?>">
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>
</div>
</div>
</div>

</div>

</div>


<!-- block 15/12 -->
<?php $blkFifteen = json_decode( $sec_fifteen['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="heading15">
<h5 class="mb-0"><a name="section15" id="section15"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapse15" aria-expanded="true" aria-controls="collapse15" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapse15#section15';">Twelfth Section</button>
</h5>
</div>
<div id="collapse15" class="collapse" aria-labelledby="heading15" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmFifteen" id="frmFifteen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmFifteen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Nursary</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="nursaryBanner_img"><img src="<?=base_url();?>/uploads/home/<?=$blkFifteen[0]['nursaryBanner']?>" height="100"></div>
<input type="file" name="nursaryBanner" id="nursaryBanner" class="d-none">

<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkFifteen[0]['block_title']?>">
</div>

<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkFifteen[0]['bnrUrl']?>">
</div>
</div>

<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockFifteenItems');" value="Add New Row"></div>
</div>
<div id="blockFifteenItems" class="pt-1">

<?php
$i = 0;
foreach($blkFifteen as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockFifteenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockFifteenItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>
</div>
</div>
</div>


<!-- block 16/13 -->
<?php $blkSixteen = json_decode( $sec_sixteen['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="heading16">
<h5 class="mb-0"><a name="section16" id="section16"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapse16" aria-expanded="true" aria-controls="collapse16" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapse16#section16';">Thirteenth Section</button>
</h5>
</div>
<div id="collapse16" class="collapse" aria-labelledby="heading16" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmSixteen" id="frmSixteen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmSixteen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Health & Safety Background</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x350 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="healthBanner_img"><img src="<?=base_url();?>/uploads/home/<?=$blkSixteen[0]['healthBanner']?>" height="100"></div>
<input type="file" name="healthBanner" id="healthBanner" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_title" required="required" value="<?=$blkSixteen[0]['block_title']?>">
</div>
</div>
</div>


<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockSixteenItems');" value="Add New Row"></div>
</div>
<div id="blockSixteenItems" class="pt-1">

<?php
$i = 0;
foreach($blkSixteen as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockSixteenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockSixteenItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>
</div>
</div>
</div>





<!-- block 17/14 -->
<?php $blkSeventeen = json_decode( $sec_seventeen['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="heading17">
<h5 class="mb-0"><a name="section17" id="section17"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapse17" aria-expanded="true" aria-controls="collapse17" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapse17#section17';">Fourteenth Section</button>
</h5>
</div>
<div id="collapse17" class="collapse" aria-labelledby="heading17" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmSeventeen" id="frmSeventeen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmSeventeen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-12">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_heading" required="required" value="<?=$blkSeventeen[0]['block_title']?>">
</div>
</div>
</div>


<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockSeventeenItems');" value="Add New Row"></div>
</div>
<div id="blockSeventeenItems" class="pt-1">

<?php
$i = 0;
foreach($blkSeventeen as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" class="form-control" placeholder="Product image" value="<?=$rows['prodImg'];?>" id="imgblockSeventeenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockSeventeenItems<?=$i;?>"><?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?></div>
</div>
</div>
	
<?php };
endforeach;
?>

</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>


<!-- block 18/15 -->
<?php $blkEigthteen = json_decode( $sec_eigthteen['block_content'],true );?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="heading18">
<h5 class="mb-0"><a name="section18" id="section18"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapse18" aria-expanded="true" aria-controls="collapse18" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapse18#section18';">Fifteenth Section</button>
</h5>
</div>
<div id="collapse18" class="collapse" aria-labelledby="heading18" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmEighteen" id="frmEighteen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmEighteen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-3">
<div class="col-md-4">
<strong>Moms & Maternity</strong>
<div class="py-2"><small><p>The image format is .jpg, .png, .gif and size of 1230x250 pixels.</p></small></div>
</div>
<div class="col-md-8">
<div class="sdropBox mb-3" id="momsBanner_img"><img src="<?=base_url();?>/uploads/home/<?=$blkEigthteen[0]['momsBanner']?>" height="100"></div>
<input type="file" name="momsBanner" id="momsBanner" class="d-none">
<div class="input-group mb-3">
<div class="input-group-prepend">
<span class="input-group-text" id="basic-addon1">Block Heading</span>
</div>
<input type="text" class="form-control" placeholder="Block Heading" aria-label="Block Heading" aria-describedby="basic-addon1" name="block_heading" required="required" value="<?=$blkEigthteen[0]['block_heading']?>">
</div>
<label>Banner (Button) URL</label><input type="text" name="bnrUrl" class="form-control" placeholder="#" value="<?=$blkEigthteen[0]['bnrUrl']?>">
</div>
</div>


<div class="row pt-4">
<div class="col-md-6"><strong>Product List</strong></div>
<div class="col-md-6 text-right"><input type="button" class="btn btn-sm btn-warning" onclick="addThreRows('blockEighteenItems');" value="Add New Row"></div>
</div>
<div id="blockEighteenItems" class="pt-1">

<?php
$i = 0;
foreach($blkEigthteen as $rows):
$i++;
if($i > 1){
?>
<div class="row position-relative pt-2">
<?php if($i > 2){echo '<div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div>';}?>
<div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required="required" value="<?=$rows['prodName'];?>"></div>
<div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required="required" value="<?=$rows['prodUrl'];?>"></div>
<div class="col-md-4">
<input type="hidden" name="prodImg[]" value="<?=$rows['prodImg'];?>" class="form-control d-none" id="imgblockEighteenItems<?=$i;?>">
<div class="imgthumbnail" sizesh="250" sizesv="250" id="blockEighteenItems<?=$i;?>"> <?php if(!empty($rows['prodImg'])){echo '<img src="'.base_url().'/uploads/home/'.$rows['prodImg'].'">';}?> </div>
</div>
</div>
	
<?php };
endforeach;
?>
</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>
</form>
</div>
</div>
</div>


<!-- block 19 -->
<?php $jsonObj = json_decode($frmNinteen['block_content'],true); ?>
<div class="card rounded-0">
<div class="card-header bg-light btn-light btn text-left" id="heading19">
<h5 class="mb-0"><a name="section19" id="section19"></a>
<button class="btn btn-link btn-block text-left" data-toggle="collapse" data-target="#collapse19" aria-expanded="true" aria-controls="collapse19" onclick="location.href='<?=base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings&panel=collapse19#section19';">Sixteenth Section</button>
</h5>
</div>
<div id="collapse19" class="collapse" aria-labelledby="heading19" data-parent="#accordion">
<div class="card-body">
<form method="post" name="frmNinteen" id="frmNinteen" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBlock&homeblock=frmNinteen">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>

<div class="row pt-2">
<div class="col-md-12 pb-2"><strong>Images Before Footer</strong></div>
<div class="col-md-4">
<div class="sdropBox" id="imgOnebl19"><?php if(!empty($jsonObj[0]['bnrone'])){echo '<img src="'.base_url().'/uploads/home/'.$jsonObj[0]['bnrone'].'" height="100">';}?></div>
<input type="file" name="bnrone" id="bl19_bnrone" class="d-none">
<label>Image URL</label><input type="text" name="bl19_bnrone_url" class="form-control" value="<?=$jsonObj[0]['bl19_bnrone_url']?>">
</div>

<div class="col-md-4">
<div class="sdropBox" id="imgTwobl19"><?php if(!empty($jsonObj[0]['bnrtwo'])){echo '<img src="'.base_url().'/uploads/home/'.$jsonObj[0]['bnrtwo'].'" height="100">';}?></div>
<input type="file" name="bnrtwo" id="bl19_bnrtwo" class="d-none">
<label>Image URL</label><input type="text" name="bl19_bnrtwo_url" class="form-control" value="<?=$jsonObj[0]['bl19_bnrtwo_url']?>">
</div>

<div class="col-md-4">
<div class="sdropBox" id="imgThreebl19"><?php if(!empty($jsonObj[0]['bnrthree'])){echo '<img src="'.base_url().'/uploads/home/'.$jsonObj[0]['bnrthree'].'" height="100">';}?></div>
<input type="file" name="bnrthree" id="bl19_bnrthree" class="d-none">
<label>Image URL</label><input type="text" name="bl19_bnrthree_url" class="form-control" value="<?=$jsonObj[0]['bl19_bnrthree_url']?>">
</div>
</div>

<div class="row pt-4">
<div class="col-md-12 py-2"><strong>Statistics</strong></div>
<div class="col-md-4">No. of Products<br><input type="text" name="bullet_1" class="form-control" value="<?=$jsonObj[0]['bullet_1']?>" required="required"></div>
<div class="col-md-4">No of Brands<br><input type="text" name="bullet_2" class="form-control" value="<?=$jsonObj[0]['bullet_2']?>" required="required"></div>
<div class="col-md-4">No of Users<br><input type="text" name="bullet_3" class="form-control" value="<?=$jsonObj[0]['bullet_3']?>" required="required"></div>
<div class="col-md-4 pt-2">Policy<br><input type="text" name="bullet_4" class="form-control" value="<?=$jsonObj[0]['bullet_4']?>" required="required"></div>
<div class="col-md-4 pt-2">Shipping<br><input type="text" name="bullet_5" class="form-control" value="<?=$jsonObj[0]['bullet_5']?>" required="required"></div>

</div>

<div class="row pt-3">
<div class="col-md-12 text-right"><input type="submit" class="btn btn-sm btn-info" value="Save Details"></div>
</div>

</form>
</div>
</div>
</div>

</div>
</div>

</div>     
</div>
</div>
</section>








<!-- page content end -->

<div class="pmessage">Action Message</div>
<form method="post" name="fileUploader" id="fileUploader" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveImages">
<input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="file" name="prodUploader" id="prodUploader" class="d-none">
<input type="hidden" id="uploaderid" name="uploaderid">
<input type="hidden" id="sizesh" name="sizesh">
<input type="hidden" id="sizesv" name="sizesv">
</form>

<div class="modal fade" id="pacatListModal" tabindex="-1" role="dialog" aria-labelledby="pacatListModal" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header px-4 py-2 bg-danger">
<h5 class="modal-title">Add Items</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
<form method="post" name="ItemAdder" id="ItemAdder" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=addItems">
  <div class="p-1">
  <input type="hidden" class="txt_csrf" name="<?=csrf_token();?>" id="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
  <label><strong>Select Item<span class="text-danger">*</span></strong></label>
  <select name="pacatList" id="pacatList" class="form-control" onchange="setSlug(this);" required>  
  </select>
  
  <label><strong>Title<span class="text-danger">*</span></strong></label>
  <input type="text" name="item_title" id="item_title" class="form-control" required="required">
  
  <label><strong>Sub Title</strong></label>
  <input type="text" name="item_subtitle" id="item_subtitle" class="form-control">

  <label><strong>Button Text<span class="text-danger">*</span></strong></label>
  <input type="text" name="btnTxt" id="btnTxt" class="form-control" placeholder="Shop now" required="required">  
  
  <label><strong>Button URL<span class="text-danger">*</span></strong></label>
  <input type="text" name="btnUrl" id="btnUrl" class="form-control" placeholder="#" required="required">  
  
  <div class="row pt-1">
  <div class="col-md-8">
  <label><small class="text-danger">Image size: 500x500px</small><span class="text-danger">*</span></label>
  <input type="file" name="itemFile" id="itemFile" class="form-control">
  </div>
  <div class="col-md-4 pt-4">
  <input type="hidden" name="parentCategory" id="parentCategory">
  <input type="hidden" name="itemId" id="itemId">
  <input type="hidden" name="itemName" id="itemName">
  <input type="hidden" name="catSlug" id="catSlug">
  <input type="hidden" name="catText" id="catText">
  <input type="reset" id="ItemAdderReset" class="d-none">
  <input type="submit" name="submit" value="ADD ITEM" class="btn btn-info btn-block" id="ItemAdderBTN"></div>
  </div>
  </div>
</form>
</div>
</div>
</div>
</div>


<div class="modal fade" id="brandListModal" tabindex="-1" role="dialog" aria-labelledby="brandListModal" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header px-4 py-2 bg-danger">
<h5 class="modal-title">Select Brand</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
<form method="post" name="saveBrands" id="saveBrands" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBrands">
<div class="p-4">
<div class="mybrandList"></div>
</div>
</form>
</div>
</div>
</div>
</div>


<div class="modal fade" id="brandstoreListModal" tabindex="-1" role="dialog" aria-labelledby="brandstoreListModal" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header px-4 py-2 bg-danger">
<h5 class="modal-title">Select Brand Stores</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
<form method="post" name="saveBrandstore" id="saveBrandstore" enctype="multipart/form-data" action="<?=base_url();?>/admin/homepage-settings?action=saveBrandStore">
<div class="p-4">
<div class="brandstoreList"></div>
</div>
</form>
</div>
</div>
</div>
</div>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>    
<script src="<?php echo base_url();?>/assets/admin/dropzone.js"></script>
<script>var base_url = '<?php echo base_url();?>';</script>
<script src="<?php echo base_url();?>/assets/admin/homepage.js?v=<?=rand();?>"></script>
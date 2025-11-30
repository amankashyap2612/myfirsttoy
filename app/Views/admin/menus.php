<?php 
$session = session();
?>
<style>
.panelTitle {font-weight: bold;padding-top: 5px;color: #8f0404;font-size: 1.2em;}
.button-block{position: absolute;width: 50px;right: 0;}
</style>
<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/plugins/summernote/summernote-bs4.min.css"> 
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Menus</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Menus</li>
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
<div class="row">
<div class="col-md-12">
<div class="text-right mb-2">
<button class="btn btn-sm btn-info addParentmenu pill">Create Main Menus</button>
<button class="btn btn-sm btn-dark addBottommenu">Create Footer Menus</button>
</div>
</div>
</div>

<div class="card card-primary card-outline">
<div class="card-body">
<h4 class="text-info"><strong>Main Menu</strong> <small><em>(Top menu)</em></small></h4>
<div id="admParentmenu"></div>
</div>
</div>

<div class="card card-info card-outline mt-4">
<div class="card-body">
<h4 class="text-info"><strong>Footer Menu</strong> <small><em>(Botton menu)</em></small></h4>
<div id="admBottommenu"></div>
</div>
</div>
</div>     
</div>
</div>
</section>

<!-- main menu -->

<div class="modal fade" id="pmenuModal" tabindex="-1" role="dialog" aria-labelledby="pmenuModal" aria-hidden="true">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-header px-4 py-2 bg-info">
<h5 class="modal-title">Create Main Menus<small>(Top Menus)</small></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body position-relative">
<div class="categoryList"></div>
<div class="brandList"></div>
<div class="pmessage"></div>
<div class="row">
<div class="col-sm-6">
<div class="panelTitle">Add Parent Menu</div>
</div>
<div class="col-sm-3">
<button type="button" class="btn btn-sm btn-info addNewparent btn-rounded btn-block disabled">Add Parent Menu</button>
</div>
<div class="col-sm-3">
<button type="button" class="btn btn-sm btn-primary addNewchild btn-rounded btn-block">Add Category Menu</button>
</div>
</div>
<!-- add parent menus -->
<div class="row py-2" id="divparentmenu">
<form name="frmMmenu" id="frmMmenu" method="post" class="form-horizontal">
<input type="hidden" class="txt_csrfname" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="menu_type" id="menu_type" value="topmenu">
<div class="row p-2">
<div style="padding:15px; background:#DDD; border-radius:10px">
<div class="row">
<div class="col-sm-2">
<label for="url_type" class="col-sm-12 col-form-label">URL Type<span class="text-danger">*</span></label>
<select class="custom-select" name="url_type" id="url_type" required>
<option value="page">Page</option>
<option value="post">Post</option>
<option value="product" selected>Product</option>
</select>
</div>
<div class="col-sm-4">
<label for="parent_menu_title" class="col-sm-12 col-form-label">Parent Menu Title<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="parent_menu_title" id="parent_menu_title" placeholder="Menu title" required autocomplete="off">
</div>
<div class="col-sm-6">
<label for="parent_menu_url" class="col-sm-12 col-form-label">Parent Menu URL<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="parent_menu_url" id="parent_menu_url" placeholder="Menu url" required autocomplete="off" onClick="create_url(this.id);">
</div>
<!-- ---------- -->
<div class="col-sm-2 text-center">
<label for="parent_menu_order" class="col-sm-12 col-form-label">Position 1-9</label>
<input type="number" class="form-control text-center" name="parent_menu_order" id="parent_menu_order" placeholder="Order" value="0">
</div>
<div class="col-sm-3">
<label for="menu_order" class="col-sm-12 col-form-label">Target</label>
<select class="form-control" name="menu_target" id="menu_target">
<option value="_self" selected>_self</option>
<option value="_blank">_blank</option>
</select>
</div>

<div class="col-sm-1 text-center">
<label for="delmenu" class="col-sm-12 col-form-label">Status</label>
  <input type="checkbox" name="active_status" id="active_status" value="1" checked>
</div>
<div class="col-sm-6 pt-5 text-right">
<input type="reset" name="reset" id="refrmMmenu" class="btn btn-light btn-sm" value="RESET">
<input type="submit" name="savepmenu" id="savepmenu" class="btn btn-info btn-sm" value="SAVE MENU">
</div>
</div>
</div>
</div>
</form>
</div>

<!-- add childs menus -->
<div class="row pt-2" style="display:none" id="divchildmenus">
<form name="frmChildmenu" id="frmChildmenu" method="post" class="form-horizontal">
<input type="hidden" class="txt_csrfname" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="menu_type" id="menu_type" value="topmenu">
<div class="row p-2">
<div style="padding:15px; background:#DDD; border-radius:10px">
<div class="row">
<div class="col-sm-3">
<label for="menu_parent" class="col-sm-12 col-form-label">Parent Category<span class="text-danger">*</span></label>
<select class="custom-select" name="menu_parent" id="menu_parent" required>
<option value="2" selected>None</option>
</select>
</div>
<div class="col-sm-4">
<label for="parent_menu_title" class="col-sm-12 col-form-label">Menu Title<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="child_menu_title" id="child_menu_title" placeholder="Menu title" required autocomplete="off">
</div>
<div class="col-sm-5">
<label for="parent_menu_url" class="col-sm-12 col-form-label">Menu URL<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="child_menu_url" id="child_menu_url" placeholder="Menu url" required autocomplete="off"  onClick="create_prod_url(this.id);">
</div>
<div class="col-sm-3">
<label for="child_menu_order" class="col-sm-12 col-form-label">Menu Order 1-~</label>
<input type="number" class="form-control text-center" name="child_menu_order" id="child_menu_order" placeholder="Order" value="0">
</div>
<div class="col-sm-3">
<label for="child_menu_target" class="col-sm-12 col-form-label">Target</label>
<select class="form-control" name="child_menu_target" id="child_menu_target">
<option value="_self" selected>_self</option>
<option value="_blank">_blank</option>
</select>
</div>
<div class="col-sm-2 text-center">
<label for="delmenu" class="col-sm-12 col-form-label">Status</label>
  <input type="checkbox" name="active_status" id="active_status" value="1" checked>
</div>
<div class="col-sm-4 text-right mt-4 pt-3">
<input type="reset" name="reset" id="refrmChmenu" value="RESET" class="btn btn-light btn-sm">
<input type="submit" name="savecmenu" id="savecmenu" class="btn btn-primary btn-sm" value="SAVE MENU">
</div>
</div>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>

<!-- child menus -->

<div class="modal fade" id="editptModal" tabindex="-1" role="dialog" aria-labelledby="editptModal" aria-hidden="true">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-header px-4 py-2 bg-danger">
<h5 class="modal-title">Edit Parent Menu</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
<form name="updatefrmMmenu" id="updatefrmMmenu" method="post" class="form-horizontal" action="<?=base_url();?>/admin/menus?pm=menus&cm=menus&action=saveparents">
<input type="hidden" class="txt_csrfname" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="editableparent"></div>
</form>
</div>
</div>
</div>
</div>


<div class="modal fade" id="editMenModal" tabindex="-1" role="dialog" aria-labelledby="editMenModal" aria-hidden="true">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-header px-4 py-2 bg-primary">
<h5 class="modal-title">Edit Menu</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
<form name="updatefrmCmenu" id="updatefrmCmenu" method="post" class="form-horizontal" action="<?=base_url();?>/admin/menus?pm=menus&cm=menus&action=savechilds">
<input type="hidden" class="txt_csrfname" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="editablemenu"></div>
</form>
</div>
</div>
</div>
</div>



<!-- footer menu -->

<div class="modal fade" id="foomenuModal" tabindex="-1" role="dialog" aria-labelledby="foomenuModal" aria-hidden="true">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<form name="frmFoomenus" id="frmFoomenus" method="post" action="<?php echo base_url().'/admin/menus?pm=menus&cm=menus';?>" class="form-horizontal">
<input type="hidden" class="txt_csrfname" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<input type="hidden" name="menu_type" id="menu_type" value="bottommenu">
<div class="modal-header px-4 py-2 bg-info">
<h5 class="modal-title">Add Bottom Menus</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
<div id="stsmessage"></div>
<div class="row">
<div class="col-sm-3">
<label for="menu_block" class="col-sm-12 col-form-label">Block<span class="text-danger">*</span></label>
<select class="form-control" name="menu_block" id="menu_block" required>
<option value="" selected>Select Block</option>
<option value="CATEGORIES">CATEGORIES</option>
<option value="COMPANY INFO">COMPANY INFO</option>
<option value="MYFIRSTOYS PARENTING">MYFIRSTOYS PARENTING</option>
<option value="REGIONAL PARENTING">REGIONAL PARENTING</option>
<option value="SHIPPING AND POLICIES">SHIPPING AND POLICIES</option>
<option value="CONNECT WITH US">CONNECT WITH US</option>
<option value="OUR APPS">OUR APPS</option>
<option value="KIDS LEARNING AND EDUCATIONAL APPS">KIDS LEARNING AND EDUCATIONAL APPS</option>
<option value="SHOP INTERNATIONAL">SHOP INTERNATIONAL</option>
</select>
</div>
<div class="col-sm-4">
<label for="parent_menu_title" class="col-sm-12 col-form-label">Menu Title<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="menu_title" id="menu_title" placeholder="Menu title" required autocomplete="off">
</div>
<div class="col-sm-5">
<label for="parent_menu_url" class="col-sm-12 col-form-label">Menu URL<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="menu_url" id="menu_url" placeholder="Menu url" required autocomplete="off">
</div>

<div class="col-sm-3">
<label for="menu_order" class="col-sm-12 col-form-label">Target</label>
<select class="form-control" name="menu_target" id="menu_target">
<option value="_self" selected>_self</option>
<option value="_blank">_blank</option>
</select>
</div>

<div class="col-sm-3 text-center">
<label for="parent_menu_order" class="col-sm-12 col-form-label">Position 1-~</label>
<input type="number" class="form-control text-center" name="menu_order" id="menu_order" placeholder="Order" value="0">
</div>
<div class="col-sm-1 text-center">
<label for="delmenu" class="col-sm-12 col-form-label">Status</label>
  <input type="checkbox" name="active_status" id="active_status" value="1" checked>
</div>

<div class="col-sm-5 text-right pt-5">
<input type="reset" name="resetFform" id="resetFform" class="btn btn-light btn-sm" value="RESET">
<input type="submit" name="savefoomenu" id="savefoomenu" class="btn btn-info btn-sm" value="SAVE MENU">
</div>
</div>
</div>
</form>
</div>
</div>
</div>

<div class="modal fade" id="editfoModal" tabindex="-1" role="dialog" aria-labelledby="editfoModal" aria-hidden="true">
<div class="modal-dialog modal-lg" role="document">
<div class="modal-content">
<div class="modal-header px-4 py-2 bg-primary">
<h5 class="modal-title">Edit Footer Menu</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body">
<form name="updatefrmCmenu" id="updatefrmCmenu" method="post" class="form-horizontal" action="<?=base_url();?>/admin/menus?pm=menus&cm=menus&action=savefoomenu">
<input type="hidden" class="txt_csrfname" name="<?=csrf_token();?>" value="<?=csrf_hash();?>"/>
<div class="editablefooter"></div>
</form>
</div>
</div>
</div>
</div>



<!-- page content end -->
<script type="text/javascript">
var base_url = '<?php echo base_url();?>';
</script>
<script src="<?php echo base_url();?>/assets/admin/menus.js?v=<?=time();?>"></script>

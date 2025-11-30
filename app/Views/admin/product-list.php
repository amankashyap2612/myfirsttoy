<?php $session = session();?>
<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/admin/plugins/summernote/summernote-bs4.min.css">
<style>
.note-editor.note-airframe .note-editing-area, .note-editor.note-frame .note-editing-area{ min-height:200px}
.search-icon{ position:absolute; cursor:pointer; top:8px; right:10px; z-index:2; color:#CCC}
.splDiv {max-width: 108px !important;flex: 0 0 108px;}
.glImage {border-radius: 50%;overflow: hidden;position: absolute; z-index: 1;box-shadow: 1px 0px 3px #000;}
.prodList::-webkit-scrollbar { width: 3px; height:3px}
.prodList::-webkit-scrollbar-track { background: #f1f1f1;}
.prodList::-webkit-scrollbar-thumb { background: #17a2b8;}
.prodList::-webkit-scrollbar-thumb:hover {background: #17a2b8;}
.keephidden {display: none;} .viewmorefield{ cursor:pointer; font-size:30px;}
.input-wrapper{width:auto;max-height:200px; width:108px; position:absolute; background:#FFF; z-index:1}
::-webkit-scrollbar{ width: 6px;}
::-webkit-scrollbar-track{ -webkit-box-shadow: inset 0 0 3px rgba(0,0,0,0.3);}
::-webkit-scrollbar-thumb{ background-color: darkgrey; outline: 1px solid slategrey;}
</style> 
<div class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1 class="m-0">Inventory List<?php //ecsho ucfirst($pagetitle);?></h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="<?php echo base_url();?>" title="Dashboard">Home</a></li>
<li class="breadcrumb-item active">Inventory List<?php //echo ucfirst($pagetitle);?></li>
</ol>
</div>
</div>
</div>
</div>
<!-- page content start -->


<section class="content">
<div class="container-fluid">

<div class="row mb-3">
<div class="col-md-3">
<a href="<?php echo base_url();?>/admin/product?pm=products&cm=addproduct" class="btn btn-sm btn-info rounded-0">Add New Product</a> 
<a href="<?php echo base_url();?>/admin/product?pm=products&cm=addproduct" class="btn btn-sm btn-light bg-white rounded-0" style="border:solid #CCC 1px"><i class="fa fa-plus"></i></a>
</div>
<div class="col-md-6 text-center"> <?php echo $totlDisp; ?> </div>
<div class="col-md-3">
<div class="position-relative">
<i class="fa fa-search search-icon"></i>
<form method="get" action="<?php echo base_url();?>/admin/product" name="filterForm" id="filterForm">
<input type="text" autocomplete="off" name="search" class="form-control form-control-sm rounded-0" placeholder="Search ...">

<input type="hidden" name="pm" value="products">
<input type="hidden" name="cm" value="editproduct">
<input type="hidden" name="action" value="list">
<input type="hidden" class="btn btn-warning btn-sm rounded-0" name="submit1" value="SUBMIT">
</form>
</div>
</div>
</div>
<?php echo $message;?>
<div class="card rounded-0 p-4">
<!-- filter area -->
<div class="row">
<div class="col-md-12">
<div class="bg-info py-3 pl-4 pr-4 mb-3">
<form method="get" action="<?php echo base_url();?>/admin/product" name="filterForm" id="filterForm">
<input type="hidden" name="pm" value="products">
<input type="hidden" name="cm" value="editproduct">
<input type="hidden" name="action" value="list">
<div class="row">
<div class="col-md-1 text-center">Filters</div>
<div class="col-md-1 px-0 mx-1 splDiv">
<select class="form-control form-control-sm rounded-0" name="gender">
<option value="" selected>Gender</option>
<option value="Boys">Boys</option>
<option value="Girls">Girls</option>
<option value="Unisex">Unisex</option>
</select>
</div>
<div class="col-md-1 px-0 mx-1 splDiv">
<select class="form-control form-control-sm rounded-0" name="agegroup">
<option value="" selected>Age Group</option>
<option value="0-18 Months">0-18 Months</option>
<option value="18-36 Months">18-36 Months</option>
<option value="3-5 Years">3-5 Years</option>
<option value="5-7 Years">5-7 Years</option>
<option value="7-9 Years">7-9 Years</option>
<option value="9-12 Years">9-12 Years</option>
<option value="12+ Years">12+ Years</option>
</select>
</div>
<div class="col-md-1 px-0 mx-1 splDiv">
<select class="form-control form-control-sm rounded-0" name="delivertype">
<option value="" selected>Delivery Condition</option>
<option value="New">New</option>
<option value="Furnished">Furnished</option>
</select>
</div>
<div class="col-md-1 px-0 mx-1 splDiv">
<div class="input-wrapper">
<select class="form-control form-control-sm rounded-0" name="brand" onfocus="this.size=5;" onblur="this.size=1;" onchange="this.size=1; this.blur();">
<option value="" selected>Brand</option>
<?php echo $brandList;?>
</select>
</div>
</div>
<div class="col-md-1 px-0 mx-1 splDiv">
<div class="input-wrapper">
<select class="form-control form-control-sm rounded-0" name="category" onfocus="this.size=5;" onblur="this.size=1;" onchange="this.size=1; this.blur();">
<option value="" selected>Category</option>
<?php echo $categoryList;?>
</select>
</div>
</div>
<div class="col-md-1 px-0 mx-1 splDiv">
<div class="input-wrapper">
<select class="form-control form-control-sm rounded-0" name="origin" onfocus="this.size=5;" onblur="this.size=1;" onchange="this.size=1; this.blur();">
<option value="" selected>Origin</option>
<?php echo $countryList;?>
</select>
</div>
</div>
<div class="col-md-1 px-0 mx-1 splDiv">
<select class="form-control form-control-sm rounded-0" name="status">
<option value="" selected>Status</option>
<option value="1">Publish</option>
<option value="2">Draft</option>
</select>
</div>
<div class="col-md-1 text-center">
<input type="submit" class="btn btn-warning btn-sm rounded-0" name="submit" value="SUBMIT">
</div>
</div>
</form>
</div>
</div>
</div>
<!-- filter area -->

<div class="row">
<div class="col-md-12">
<div class="prodList table-responsive">
<?php echo $productList;?>
</div>
</div>
</div>
</div>

<div class="row">
<div class="col-md-10">
<?php 
$session = session();
$showRecords = $session->get('record_pr_page');
echo $pagings;
?>
</div>
<div class="col-md-1 text-right"><i class="fas fa-chevron-circle-right fa-chevron-circle-left viewmorefield text-info" title="view all fields"></i></div>
<div class="col-md-1 text-right"> 
<select class="form-control form-control-sm" onChange="setRecords(this.value);">
<option value="10" <?php if(!empty($showRecords) && $showRecords == 10){ echo 'selected';}?>>10</option>
<option value="20" <?php if(!empty($showRecords) && $showRecords == 20){ echo 'selected';}?>>20</option>
<option value="30" <?php if(!empty($showRecords) && $showRecords == 30){ echo 'selected';}?>>30</option>
<option value="50" <?php if(!empty($showRecords) && $showRecords == 50){ echo 'selected';}?>>50</option>
<option value="70" <?php if(!empty($showRecords) && $showRecords == 70){ echo 'selected';}?>>70</option>
<option value="100" <?php if(!empty($showRecords) && $showRecords == 100){ echo 'selected';}?>>100</option>
</select>
</div>
</div>


</div>
</section>


<!-- page content end -->
<script type="text/javascript">
function setRecords(str){
  $.ajax({
  url: '<?php echo base_url();?>/admin/product?pm=products&cm=editproduct&action=setRecordperpage&vals='+str,
  type: "GET",
  success: function(data){ console.log(data); window.location.href = '<?=base_url()?>/admin/product?pm=products&cm=editproduct&action=list';},
  error: function(){ alert('something went wrong, try again!'); }
  });
}

$('.viewmorefield').on('click', function(e) {
      $('.viewmorefield').toggleClass("fa-chevron-circle-right");
      e.preventDefault();
    });
	
$('.viewmorefield').click(function(e) {
		
  $('.keephidden').toggle(function () { $(".keephidden").css({display: "block"}); }, function () { $(".keephidden").css({dispaly: "none"}); });	
});


    document.getElementById('searchInput').addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            document.getElementById('filterForm').submit();
        }
    });
</script>
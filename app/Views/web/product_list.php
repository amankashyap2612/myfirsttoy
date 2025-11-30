<link href="<?php echo base_url();?>/assets/css/all-products.css?v=1.0.1" rel="stylesheet" type="text/css"/>
<div class="product-loader"></div>
<div class="bg-white">
<div class="containers py-2 bg-white" style="margin-bottom:80px">
<div class="row">
<div class="col-md-12">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 bg-transparent">
<li class="breadcrumb-item"><a href="<?=base_url();?>">Home</a></li>
<li class="breadcrumb-item"><a href="<?=base_url();?>/products">products</a></li>
<!--<li class="breadcrumb-item active" aria-current="page"><?/*=$current_category;*/?></li>-->
</ol>
</nav>
</div>
</div>


<div class="row mt-3">
<div class="col-md-2 position-relative filterPanel mobnone">
<span class="filter-mob-btn">Show Filter</span>
<div class="filterpnl">
<?php 
/*
<div class="py-1 mb-1 R13_42 deliver_to_pincode d-none">DELIVER TO PINCODE <span class="text-info">110008</span></div>
<div class="py-1 mb-1 R13_42 position-relative">CHECK DELIVERY DETAILS <span class="deliveryqustionpar">[?] 
<span class="deliveryqustion">Choose your locality to get delivery time. Actual time may vary depending on other items in your order.</span></span>
</div>
<div class="pincode_check">
<div class="value_chk">
<input type="text" placeholder="Enter Pin Code" id="tatpin" onkeypress="return isNumber(event);">
<span class="check_txt R12_orange" onclick="tatapi()">CHECK</span>
<span class="validate_error error_msg" id="taterr" style="display: none;">Please Enter Valid Pincode</span>
</div>
</div>
*/
?>

<div class="p-2 mt-2 mb-2 R13_42 text-dark" style="background:#eee">FILTER BY <span class="clearFilters">Clear All</span></div>

<!--<div class="p-2 mb-2 R13_42"><i class="mdi mdi-check text-white"></i> <?=$current_category;?></div>-->

<?=$mYfilters;?>

</div>
</div>


<div class="col-md-10 contentPanel">

<div class="FilterList">
<div class="row">
<div class="col-md-10">
<div class="robotoMB mb-2 pt-1"><?=$current_category;?><span class="robotoL"> (<?=$total_products;?> Results)</span></div>
</div>
<div class="col-md-2">
<select name="shortby" id="shortby" class="custom-select rounded-0" style="height: 26px; padding: 0 5px;">
<option value="" selected>Sort by:Select</option>
<option value="new-arrivals">New Arrivals</option>
<option value="best-seller">Best Seller</option>
<option value="discounted">Discounted</option>
<option value="price">Price</option>
<option value="name">Name</option>
<option value="top-rated">Top Rated</option>
</select>
</div>
</div>
</div>

<div class="productList">
<div id="productList"></div>
<div id="noproductList"></div>
</div>

</div>
</div>

</div>
<div>

<div class="bg-other-products">
<div class="containers">

<div class="row">

<div class="col-12 text-center pb-3">
<h3>You may also like</h3>
<h6>Beyond more stoic this along goodness this sed wow manatee mongos flusterd<br>
impressive man farcrud opened.
</h6>
</div>
</div>
<div id="carouselRelprod" class="carousel slide">
<div class="other_owlCarousel owl-carousel row w-100 mx-auto" role="listbox">
<?=$relatedProducts;?>
</div>
</div>

</div>
</div>


<div class="bg-buy-togather">
<div class="containers">
<div class="row">
<div class="col-12 text-center pb-3">
<h4>Frequently Bought Together</h4>
</div>
</div>
<div id="carouselOtherprod" class="carousel slide">
<div class="other_owlCarousel owl-carousel row w-100 mx-auto" role="listbox">
<?=$boutProducts;?>
</div>
</div>
</div>
</div>


<script type="text/javascript">
var base_url = '<?=base_url();?>';
</script>    
<script type="text/javascript" src="<?=base_url();?>/assets/js/all-products.js?v=1.0.1"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/cart.js?v=1.0.1"></script>

<script>jQuery(document).ready(function() {
     jQuery('.filter-mob-btn').click(function(){  
         console.log("hii");
         $(this).text(function(i, v){
               return v === 'Show Filter' ? 'Hide Filter' : 'Show Filter'
            })
           jQuery('.filterpnl').toggleClass('filterblock');    
       });
   });</script>
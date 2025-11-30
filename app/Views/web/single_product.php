<link rel="stylesheet" href="<?php echo base_url();?>/assets/css/single-product.css?v=1.0.1"/>
<link rel="stylesheet" href="<?php echo base_url();?>/assets/css/jquery.jqZoom.css" />
<link rel="stylesheet" href="<?php echo base_url();?>/assets/css/chocolat.css" />

<script type="text/javascript" src="<?php echo base_url();?>/assets/js/jquery.jqZoom.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/jquery.chocolat.js"></script>

<style>
    body{
        height: auto;
    }
    .bg-other-products,.bg-buy-togather,.footer{
        position: relative;
    }
    .prodPics{
        max-width: 37vw;
    }
    .prod-img{
        display:flex;
    }
    .owl-nav .owl-prev{
    position: absolute;
    top: 0;
    bottom: 0;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    width: 2%;
    color: #fff;
    text-align: center;
    left: -55px;
    opacity:0.5;
    border: none;
    background:transparent;
    }
    .owl-nav .owl-next{
    position: absolute;
    top: 0;
    bottom: 0;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    width: 2%;
    color: #fff;
    text-align: center;
    right: -55px;
    opacity:0.5;
    border:none;
    background:transparent;
    }
    button:focus{
    outline:none;
    }
    @media screen and (max-width:768px){
        .prodPics{
            max-width: 100%!important;
        }
    }
</style>
<div id="productinfo_<?=$product['pid'];?>" class="bg-white">
<div class="containers pt-2 px-4" style="margin-bottom:20px">
<div class="row">
<div class="col-md-9">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 px-0 bg-transparent">
<li class="breadcrumb-item"><a href="<?=base_url();?>">Home</a></li>
<li class="breadcrumb-item"><a href="<?=base_url();?>/products">Products</a></li>
<li class="breadcrumb-item"><a href="<?=base_url();?>/products/<?=$parent_category['cat_slug'];?>"><?=$parent_category['cat_name'];?></a></li>
<?php
if($secondary_category){ echo '<li class="breadcrumb-item"><a href="'.base_url().'/products/'.$secondary_category['cat_slug'].'">'.$secondary_category['cat_name'].'</a></li>';}
?>
<!--<li class="breadcrumb-item active text-truncate" style="max-width:550px" aria-current="page"><?/*=$product['product_name'];*/?></li>-->
</ol>
</nav>
</div>
<div class="col-md-3">
<ul class="social-share">
<li>Social Share:</li>
<li><a href="#"><i class="mdi mdi-facebook-box"></i></a></li>
<li><a href="#"><i class="mdi mdi-twitter-box"></i></a></li>
<li><a href="#"><i class="mdi mdi-whatsapp"></i></a></li>
<li><a href="#"><i class="mdi mdi-email"></i></a></li>
</ul>
</div>
</div>


<?php /* **************************** page content start ************************** */ ?>


<?php 
$prodImages = explode(',', rtrim($product['product_images'],','));
$tothumb = count($prodImages);
?>
<div class="row my-4">
<div class="col-md-6 position-relative">
<div class="prodPics">
<div class="row px-3">
<div class="prod-thumbs w-25">
<?php if($tothumb > 4){echo '<div id="up"></div>';}?>
<div id="parent">     
<?php
if($prodImages){  
  $i='';
  foreach($prodImages as $thumbs): $i++;  
  if($i == 1){$activeThumb = ' activeThumb';}else{$activeThumb='';}
  echo '<div class="child"><img src="'.base_url().'/uploads/products/icons/'.$thumbs.'" thumbs="'.$thumbs.'" class="childImages '.$activeThumb.'"></div>';  
  endforeach;
};
?>
</div>
<?php if($tothumb > 4){echo '<div id="down"></div>';}?>
</div>
<div class="prod-img w-75">
<div class="mainprodimg zoom-box" id="MainView">
<i class="mdi mdi-magnify viewlightbox"></i>
<a href="<?=base_url();?>/uploads/products/<?php echo $prodImages[0];?>" class="chocolat-image firstSlide">
<img src="<?=base_url();?>/uploads/products/<?php echo $prodImages[0];?>" alt="text" class="img-fluid" id="fullImage">
</a>

<?php
if($prodImages){
  foreach($prodImages as $thumbs):  
  echo '<a href="'.base_url().'/uploads/products/'.$thumbs.'" class="chocolat-image d-none"><img src="'.base_url().'/uploads/products/'.$thumbs.'"></a>';  
  endforeach;
};
?>

</div>
</div>
</div>

<div class="row px-3">
<div class="col-12 pt-3 nopadtabs">

<?=$comboTabs;?>

</div>
</div>
</div>
</div>


<div class="col-md-6">
<div class="ml-3 rightpnl p-3">
<div class="text-left">
<i class="mdi mdi-star text-warning"></i>
<i class="mdi mdi-star text-warning"></i>
<i class="mdi mdi-star text-warning"></i>
<i class="mdi mdi-star text-warning"></i>
<i class="mdi mdi-star text-warning"></i>
<small>(5.0)</small>
</div>
<h2 class="single-prod-name"><?=$product['product_name'];?></h2>

<div class="row">
<div class="">
<small><?=$product['age_group'];?> | <?=$product['gender'];?> | <?=$parent_category['cat_name'];?></small>
</div>

</div>

<div class="product-price py-2">
<span class="sale-prices">
<?php if($product['sale_price'] > 0){ ?>
<i class="mdi mdi-currency-inr"></i><?=$product['sale_price'];?></span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i><?=$product['product_price'];?></span> <span class="discounts">SAVE <?=$product['discounts'];?>%</span>
<?php }else{?>
<i class="mdi mdi-currency-inr"></i><?=$product['product_price'];?>
<?php }?>
</div>

<div class="feature-keys"><?=$product['product_sub_text'];?></div>

<div class="product-code">Product Code: <span><?=$product['product_code'];?></span></div>

<div class="pb-3">
<small><a href="#prodmoreinfo" class="text-dark text-underline"><u>More info</u></a></small>
</div>

<div class="position-relative py-1">COLOR <span class="<?=$product['product_color'];?> prod-color" title="<?=$product['product_color'];?>"></span></div>
<div class="">Price inclusive of all taxes</div>


<div class="row py-3">
<div class="col-md-3">
<div class="addprod pt-2 position-relative">
<i class="mdi mdi-minus-circle-outline minus-prod"></i>
<span class="noofprod">1</span>
<i class="mdi mdi-plus-circle-outline add-prod"></i>
</div>
</div>
<div class="col-md-3 px-2"><button class="btn btn-by-now btn-block" onclick="buy_now(<?=$product['pid'];?>);">Buy it Now </button></div>
<div class="col-md-3 px-2"><button class="btn btn-addto-bag btn-block btn-addtobasket" onclick="addto_basket(<?=$product['pid'];?>);">Add to bag <i class="mdi mdi-basket"></i></button></div>
<div class="col-md-3">
<a href="<?= base_url() ?>/user/wishlist/<?=$product['pid'];?>" class="btn-shortlist btn btn-warning text-white <?php if($isShortlist==1){echo 'disabled';};?>"><i class="mdi mdi-heart-outline"></i> Shortlist</a>
</div>


<div class="col-12 mt-3"><hr></div>

<div class="col-md-12 prodinfo-div">

<div class="prod-description"><strong>Product Description <a name="prodmoreinfo" id="prodmoreinfo"></a></strong></div>
<div class="inn-heading pb-2 pt-2">Key Features:</div>
<div class="keyfeature"><?=$product['key_features'];?></div>
<hr>
<div class="inn-heading">Description </div>
<div class="description-div"><?=$product['product_desc'];?></div>
<hr>
<div class="inn-heading">Specification</div>
<div class="specifications">
<ul>
<?php
if(!empty($product['prod_length'])){ echo '<li><span>Product Length: </span>'.$product['prod_length'].'cm</li>';}

if(!empty($product['prod_width'])){ echo '<li><span>Product Width: </span>'.$product['prod_width'].'cm</li>';}

if(!empty($product['prod_height'])){ echo '<li><span>Product Height: </span>'.$product['prod_height'].'cm</li>';}

if(!empty($product['prod_weight'])){ echo '<li><span>Product Weight: </span>'.$product['prod_weight'].' gm</li>';}

if(!empty($product['product_qty'])){ echo '<li><span>Net Qty: </span>'.$product['product_qty'].'</li>';}

if(!empty($product['product_color'])){ echo '<li><span>Colour: </span>'.$product['product_color'].'</li>';}

if(!empty($product['product_matetial'])){ echo '<li><span>Material: </span>'.$product['product_matetial'].'</li>';}

if(!empty($product['product_content_inside'])){ echo '<li><span>Content Inside: </span>'.$product['product_content_inside'].'</li>';}

if(!empty($product['product_no_component'])){ echo '<li><span>No. of Component: </span>'.$product['product_no_component'].'</li>';}

if(!empty($product['is_exclusive'])){ echo '<li><span>Myfirstoys Exclusive: </span>'.$product['is_exclusive'].'</li>';}

if(!empty($product['best_seller'])){  echo '<li><span>Best Seller: </span>'.$product['best_seller'].'</li>'; }
?>
</ul>
</div>
<hr>
<p><strong>Other Information</strong></p>
<div class="other-info">
<ul>
<?php
if(!empty($product['style_code'])){ echo '<li><span>Style Code: </span>'.$product['style_code'].'</li>';}

if(!empty($product['country_of_origin'])){ echo '<li><span>Country of Origin: </span>'.$product['country_of_origin'].'</li>';}

if(!empty($product['commodity_name'])){ echo '<li><span>Commodity Name: Blasters: </span>'.$product['commodity_name'].'</li>';}

if(!empty($product['customer_care_address'])){ echo '<li><span>Customer Care Address: </span>'.$product['customer_care_address'].'</li>';}

if(!empty($product['care_instructions'])){ echo '<li><span>Care Instructions: </span>'.$product['care_instructions'].'</li>';}

if(!empty($product['safety_warning'])){ echo '<li><span>Safety Warning: </span>'.$product['safety_warning'].'</li>';}

if(!empty($product['marketed_by'])){ echo '<li><span>Importer Name: </span>'.$product['marketed_by'].'</li>';}

if(!empty($product['importer_address'])){ echo '<li><span>Importer Address: </span>'.$product['importer_address'].'</li>';}

if(!empty($product['Marketed by'])){ echo '<li><span>Marketed by: </span>'.$product['Marketed by'].'</li>';}

if(!empty($product['vendor_group'])){ echo '<li><span>Vendor Group: </span>'.$product['vendor_group'].'</li>';}

if(!empty($product['marketer_address'])){ echo '<li><span>Marketer Address: </span>'.$product['marketer_address'].'</li>';}

if(!empty($product['product_price'])){ echo '<li><span>MRP: </span>'.$product['product_price'].'</li>';}

if(!empty($product['manufacturing_date'])){ echo '<li><span>Manufacturing Date: </span>'.$product['manufacturing_date'].'</li>';}

?>
</ul>
<?php foreach($reviews as $review) {?>
<div>
    <p><b><?= $review->user_firstname." ".$review->user_lastname?></b></p>
    <?php for ($i = 1; $i <= 5; $i++): ?>
            <?php if ($i <= $review->rate): ?>
                <i class="fa fa-star" style="color: orange;" aria-hidden="true"></i>
            <?php else: ?>
                <i class="fa fa-star" style="color: black;" aria-hidden="true"></i>
            <?php endif; ?>
        <?php endfor; ?>
    <p><?= $review->description; ?></p>
    <?php if (!empty($review->files)): ?>
        <div>
            <?php $images = explode(',', $review->files); ?>
            <?php foreach ($images as $image): ?>
                <img width="60px;" src="<?= base_url()."/uploads/users/review-rate/".esc($image) ?>" alt="Review Image">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <hr>
    
</div>
<? } ?>
</div>
</div>
</div>

</div>
</div>
</div>

<?php /* **************************** page content end ************************** */ ?>


</div>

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


<div class="row">
<div class="col-12 pt-3">
<div class="shopwithicon">
<ul>
<li>SHOP WITH CONFIDENCE</li>
<li>Hassle Free Returns</li>
<li>Handpicked Products</li>
<li>EZ Returns</li>
</ul>
</div>
</div>
</div>


</div>
</div>

</div>

    
<script type="text/javascript">var base_url = '<?=base_url();?>';</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js"></script> 
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/single-product.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/cart.js?v=1.0.1"></script>

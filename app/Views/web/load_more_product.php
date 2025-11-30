<?php if($products){ 
echo '<div class="row pt-4">';
foreach($products as $product): 

$catid = explode(',', $product->product_categories)[1];
$category = $categoryModel->where('catid', $catid)->first();
if($category){
    $category_slug = $category['cat_slug'];
}else{
	$category_slug = 'products';
}
?>
<div class="col-md-4 p-1"> 
<div class="productgrid_block">
<div class="productgrid">
<div class="pic">
<a href="<?=base_url().'/products/'.$category_slug.'/'.$product->cus_product_slug;?>" title="<?=$product->product_name;?>">
<img id="<?=$product->pid;?>" src="<?=base_url();?>/uploads/products/thumbnails/<?php echo explode(',', $product->product_images)[0];?>" data-alt-src="<?=$product->product_images;?>" class="img-loop img-fluid" alt="<?=$product->product_name;?>" onmouseover="sMimages(this.id);">
</a>
<div class="bstsell"><?php if($product->best_seller == "Yes"){ echo '<span class="bestsell">Bestseller</span>'; } ?></div>
</div>
<div class="pdname"><?php echo $product->product_name; ?></div>
<div class="bstdeal"><?php if($product->is_exclusive == "Yes"){ echo '<span class="tddeal">Today&#39;s Deal </span>'; } ?></div>
<div class="star-div">
<i class="fa fa-star" aria-hidden="true"></i>
<i class="fa fa-star" aria-hidden="true"></i>
<i class="fa fa-star" aria-hidden="true"></i>
<i class="fa fa-star" aria-hidden="true"></i>
<i class="fa fa-star grey"></i>
<span class="reviews">(<?php echo (rand(10,100)); ?> Reviews)</span>
</div>
<div class="prices">
<?php
if($product->sale_price > 0){
	
 echo '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$product->sale_price.'</span><span class="r2 R12_42 text-secondary px-1"><del><i class="mdi mdi-currency-inr"></i> '.$product->product_price.'</del></span>';
  
}else{
	
   echo '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$product->product_price.'...</span>';
   
}
if($product->discounts > 0){echo ' <span class="r3 R12_red">'.$product->discounts.'%</span>';}
?> 
</div>

<div class="more-option">
<div class="age-group"><span><?=$product->age_group;?></span></div>
<div class="colors"><div class="arrows"></div><div class="prod-color red"></div></div>
<div class="btns">
<button class="bn_btn_addtocart" onclick="addto_basket(<?=$product->pid;?>);">Add to Cart</button> 
<button class="bn_btn_addtowishlist" onclick="addto_shortlist(<?=$product->pid;?>);">Wishlist</button>
</div>
</div>
</div>
</div>
</div>

<?php endforeach; ?>
</div>
<?php };?>
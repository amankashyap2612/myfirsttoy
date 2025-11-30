<?php $session = session();?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php if(!empty($pages['page_meta_title'])){echo $pages['page_meta_title'];}else{echo $pages['page_title'];}?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" type="image/png" href="<?php echo base_url();?>/assets/imgs/favicon.png"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="description" id="description" content="<?php if(!empty($pages['page_meta_description'])){echo $pages['page_meta_description'];}else{echo $pages['page_title'];}?>">
<meta name="keywords" id="keywords" content="<?php if(!empty($pages['page_meta_keyword'])){echo $pages['page_meta_keyword'];}else{echo $pages['page_title'];}?>">
<meta name="fragment" content="!">
<meta itemprop="description" content="<?php if(!empty($pages['page_meta_description'])){echo $pages['page_meta_description'];}else{echo $pages['page_title'];}?>">
<meta property="og:description" content="<?php if(!empty($pages['page_meta_description'])){echo $pages['page_meta_description'];}else{echo $pages['page_title'];}?>">
<meta property="al:web:url" content="https://myfirstoys.com/">
<meta property="og:image" content="">
<meta property="og:title" content="Best Baby Care Products for Newborns | Kids Shopping - Myfirstoys">
<meta property="og:url" content="https://myfirstoys.com/">
<meta name="google-site-verification" content="NcMsF_GZlUZn4e-Z7tQZx2DHZS5sZanR3QrgKvsCsqc" />   
<meta name="robots" content="noindex,nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;500;600;700&family=Roboto:wght@300&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link href="<?php echo base_url();?>/assets/css/app-main.css?v=<?php echo rand();?>" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/mdi/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/fontawesome/css/all.min.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/css/cart.css?v=1.0.1" rel="stylesheet"/>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/jquery.min.js"></script>
<script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/popper.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/app.js?v=<?php echo rand();?>"></script>
</head>
<body>
<div class="frontloader"><div></div></div>
<div class="processing-order"></div>
<div id="actionMessage"></div>
<div class="bg-white py-2">
<div class="containers">
<div class="row">
<div class="col-md-2 text-center">
<div class="brand-logo"><a href="<?php echo base_url();?>"><img src="<?php echo base_url();?>/assets/imgs/mft_logo_new.png" alt="My First Toys" title="My First Toys" /></a></div>
</div>
<div class="col-md-10 text-right">
<div class="pt-3">
<ul class="user-cart-menu">
<li><a href="<?php echo base_url();?>/products" class="text-dark"><i class="mdi mdi-store"></i> Shop</a></li>
<?php if(empty($session->get('user_firstname'))){?>
<li><a href="<?php echo base_url();?>/useraccount/login?reurl=cart" class="text-dark"><i class="mdi mdi-account"></i> Login/Register</a></li>
<?php }else{?>
<li><a href="<?php echo base_url();?>/useraccount/profile" class="text-dark"><i class="mdi mdi-account"></i> Hi <?=$session->get('user_firstname');?>!</a></li>
<?php }?>
</ul>
</div>
</div>
</div>
</div>
</div>


<div class="containers my-5">
<div class="row">
<div class="col-md-12 position-relative mb-5">

<?php
$sale_price = 0; 
$ctItems = unserialize(get_cookie('cartItems'));
?>

<!-- cart tab -->
<div class="cart-info">
<ul  class="nav nav-pills">
<li><a href="#tabcart" data-toggle="tab" class="active show">Shopping Cart (<?=$cart_count;?>)</a></li>
<li><a href="#tabshortlist" data-toggle="tab">My Shortlist (<?=$shortlist_count;?>)</a></li>
</ul>
<div class="tab-content clearfix">
<div class="tab-pane active" id="tabcart">
<?php if($cartLists){?>

<div class="row">
<div class="col-md-8">

<!-- cart contents -->
<div class="cart-content">


<?php 
if(!empty($session->get('user_firstname'))){

echo '
<div class="deliver-to-list">
<strong>Deliver to:</strong>
<div class="px-3 mt-3">

<div class="row border mb-2 bg-white">
<div class="col-md-1 text-center"><input type="radio" name="delivery_address" id="delivery_address_0" checked class="mt-3"></div>
<div class="col-md-11 pl-0"><div class="delivery_address">'.$udata['user_firstname'].' '.$udata['user_lastname'].'<br>'.$ushippingdata['street_name'].', '.$ushippingdata['landmark'].', '.$ushippingdata['city_name'].'-'.$ushippingdata['pincode'].', '.$ushippingdata['country'].'</div></div>
</div>

</div>
<a class="text-primary btn"><small>+ Add new delivery address</small></a>

</div>';	
	
}?>

<?php 
$i = 0;
$sale_price = 0;
$total_discounts = 0;
$pqty = 1;
$product_id = '';

foreach($cartLists as $cartList){
if($cartList->sale_price > 0 ){	
    $sale_price += ((int)$cartList->sale_price * (int)$ctItems[$i][1]);
    $pqty = ((int)$ctItems[$i][1]);
    $product_id = $cartList->pid;
}else{
	$sale_price += ((int)$cartList->product_price * (int)$ctItems[$i][1]);
	$product_id = ((int)$ctItems[$i][1]);
	$product_id = $cartList->pid;
}

$total_discounts += ((int)$cartList->discounts);
?>

<div class="row mb-3 border border-top-0 pb-2">
<div class="col-md-9 pr-0">
<div class="row px-3">
<div class="w-25">
<a href="<?=base_url();?>/products/all-products/<?=$cartList->product_slug;?>">
<img src="<?=base_url();?>/uploads/products/icons/<?=explode(',', $cartList->product_images)[0];?>" alt="<?=$cartList->product_name;?>" class="img-fluid">
</a>
</div>
<div class="w-75 position-relative">

<div class="productnames"><?=$cartList->product_name;?></div>
<div class="cart-actions">
<span class="remove-prod" onClick="removeCartitem(<?=$cartList->pid;?>);"><i class="mdi mdi-delete"></i> REMOVE</span> <span class="ver-div"></span> <span class="moveto-wishlist" onClick="movetoShortlist(<?=$cartList->pid;?>);"><i class="mdi mdi-heart-outline"></i> MOVE TO WISHLIST</span>
</div>

</div>
</div>
</div>
<div class="col-md-3 pl-0">
<div class="unitPrices">

<div class="sale-price"><i class="mdi mdi-currency-inr"></i><?php if($cartList->sale_price > 0){echo $cartList->sale_price;}else{echo $cartList->product_price;}?>.00</div>
<span class="mrp-price"> MRP <i class="mdi mdi-currency-inr"></i><?=$cartList->product_price;?>.00</span> 
<?php if($cartList->discounts > 0){?><span class="discount-price"><?=$cartList->discounts;?>% OFF</span><?php }?>
<div class="prod-qty" onClick="changeQuantity(<?=$ctItems[$i][0];?>,<?=$ctItems[$i][1];?>);">Qty: <span><?=$ctItems[$i][1];?></span> <i class="mdi mdi-chevron-down"></i></div>
 
</div>
</div>
</div>

<input type="hidden" id="user_id" name="user_id[]" value="<?=$session->get('user_id');?>" />
<input type="hidden" id="product_value" name="product_value[]" value="<?=$sale_price;?>.00" />
<input type="hidden" id="discount"  name="discount[]" value="<?=round($sale_price * $total_discounts / 100);?>.00" />
<input type="hidden" id="estimated_gst"  name="estimated_gst[]" value="<?php echo round($sale_price * 12.5/100);?>.00" />
<input type="hidden" id="shipping"  name="shipping[]" value="FREE" />
<input type="hidden"  id="number_of_products" name="number_of_products[]" value="<?=$ctItems[$i][1];?>" />
<input type="hidden"  id="sub_total" name="sub_total[]" value="<?=round($sale_price + ($sale_price * 12.5/100));?>.00" />
<input type="hidden"  id="amount" name="amount[]" value="<?=round($sale_price + ($sale_price * 12.5/100));?>.00" />
<input type="hidden"  id="currency" name="currency[]" value="INR" />
<input type="hidden"  id="status" name="status[]" value="captured" />
<input type="hidden"  id="payment_date" name="payment_date[]" value="<?= date("Y-m-d"); ?>" />
<input type="hidden"  id="product_id" name="product_id[]" value="<?= $product_id; ?>" />


<?php 
$i++;

};
?>
</div>
<!-- cart contents -->


<div class="card rounded-0">
<div class="card-body">
<div class="row">
<div class="col-md-6">
<?php if(empty($session->get('user_firstname'))){
echo '<a href="'.base_url().'/useraccount/login?reurl='.base_url().'/cart" class="btn theme_bg_yellow text-white btn-block py-2">LOGIN TO PLACE ORDER</a>';
};?>
</div>
<div class="col-md-6">
<?php if(empty($session->get('user_firstname'))){?>
<button class="btn btn-secondary btn-block pt-3"><span class="orderTotals"><small>Total</small><i class="mdi mdi-currency-inr"></i><small>Total</small><?=round($sale_price + ($sale_price * 12.5/100));?>.00</span> PLACE ORDER</button>
<?php }else{ ?>
<button class="btn theme_bg_yellow btn-block pt-3 text-white" onClick="showpaymentoption();"><span class="orderTotals text-dark"><small>Total</small><i class="mdi mdi-currency-inr"></i><?=round($sale_price + ($sale_price * 12.5/100));?>.00</span> PLACE ORDER</button>
<?php };?>
</div>
</div>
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

<div class="col-md-4">
<div class="gift-wrap-info">
<div class="clearfix"></div>
<div class="txtinfo">
<div class="packhead">Buying For Loved one?</div>
<div class="packinfo">Gift Wrap and personalised Message on Card.</div>
</div>
<div class="select-stat" onClick="showwrapoption();">
<i class="mdi mdi-radiobox-blank"></i>
</div>
<div class="clearfix"></div>
</div>

<div class="card rounded-0">
<div class="card-body">
<div class="cart-headings mb-2">Payment Information</div>

<div class="prodinfo">
<span class="prodtext">Value of Product(s)</span>
<span class="prodval"><i class="mdi mdi-currency-inr"></i><?=$sale_price;?>.00</span>
</div>

<div class="discounts">
<span class="discounttext">Discount(-)</span>
<span class="discountval"><i class="mdi mdi-currency-inr"></i><?=round($sale_price * $total_discounts / 100);?>.00</span>
</div>

<div class="taxes">
<span class="taxtext">Estimated GST (+)</span>
<span class="taxval"><i class="mdi mdi-currency-inr"></i><?php echo round($sale_price * 12.5/100);?>.00</span>
</div>

<div class="shippings">
<span class="shiptext">Shipping (+)</span>
<span class="shipval">FREE</span>
</div>
<div class="shippings">
<span class="shiptext">Qty.</span>
<span class="shipval"><span><?=$pqty;?></span></span>
</div>

<div class="sub-totals">
<span class="subtext">Sub Total</span>
<span class="subval"><i class="mdi mdi-currency-inr"></i><?=round($sale_price + ($sale_price * 12.5/100));?>.00</span>
</div>

<div class="totals">
<span class="finaltext">Final Payment</span>
<span class="finalval"><i class="mdi mdi-currency-inr"></i><?=round($sale_price + ($sale_price * 12.5/100));?>.00</span>
</div>
    
    
</div>
</div>

</div>

</div>

<?php 
}else{
echo '<div class="cart-content"><div class="text-center p-4">
<h3><i class="mdi mdi-cart-off"></i> <span class="text-danger">No items in your cart!</span></h3>
<p><a href="'.base_url().'/products"><i class="mdi mdi-store text-dark"></i> Shop now!</a></p>
</div></div>';	
};
?>
</div>

<div class="tab-pane" id="tabshortlist">
<div class="row">
<div class="col-md-12">
<div class="cart-content">
<div class="p-4">
<div class="row">
<?php
if($wLists){ 
foreach($wLists as $prods):

echo '<div class="col-md-3" id="'.$prods->pid.'"><div class="wishprod">';
echo '<a href="'.base_url().'/products/products/'.$prods->product_slug.'">
<img src="'.base_url().'/uploads/products/thumbnails/'.explode(',', $prods->product_images)[0].'" alt="prod" class="img-fluid"></a>';
echo '<div class="pdname">'.$prods->product_name.'</div>';
echo '<div class="prices"> <span class="B14_42"><i class="mdi mdi-currency-inr"></i> '.$prods->sale_price.'</span> <span class="r2 R12_42 text-dark"><del><i class="mdi mdi-currency-inr"></i> '.$prods->product_price.'</del></span> <span class="r3 R12_red">('.$prods->discounts.'% Off)</span></div>';

echo '<div class="pt-2">
<button class="btn btn-warning mr-2" onclick="moveto_basket('.$prods->pid.');">Add to bag <i class="mdi mdi-basket"></i></button>
<button class="btn btn-outline-secondary removeto_shortlist" onClick="removeto_shortlist('.$prods->pid.');"><i class="mdi mdi-delete"></i></button>
</div>
';
echo '</div></div>';

endforeach;
}else{
echo '<div class="col-12 text-center py-4"><h2><i class="mdi mdi-cart-off"></i> <span class="text-danger">Empty Shortlist!</span></h2></div>';			
}
?>
</div>
</div>
</div>
</div>
</div>
</div>

</div>
</div>
<!-- cart tab -->

</div>

</div>
</div>

<div class="quaList" onClick="closeCartpopup();">
<div class="qlist">
<div>Quantity</div>
<span></span>
</div>
</div>


<div class="packaging-option">
<div class="cart-wrapper">
<div class="cart-wrapper-header">
<div class="row">
<div class="col-10 pt-1">
<h6>Gift Wrap</h6>
</div>
<div class="col-2 text-center pt-1">
<i class="mdi mdi-close-circle close-wrapper" onClick="closewrapper();"></i>
</div>
</div>
</div>
<div class="cart-wrapper-content p-4">
<p><strong>Write a personalized message for your loved one!</strong></p>
<div class="input-fields"><input type="text" name="geft_sender_name" id="geft_sender_name" placeholder="Sender Name" maxlength="60"></div>
<div class="input-fields"><input type="text" name="gift_recipient_name" id="gift_recipient_name" placeholder="Recipient Name" maxlength="60"></div>
<div class="input-fields"><input type="text" name="gift_message" id="gift_message" placeholder="Message (Max 140 characters)" maxlength="140"></div>
<div class="pt-2">
<div class="row">
<div class="col-6"><input type="button" value="CANCEL" class="btn btn-sm btn-secondary btn-block" onClick="closewrapper();"></div>
<div class="col-6"><input type="button" value="SAVE" class="btn btn-sm theme_bg_yellow btn-block text-white" onClick="addgiftwrap();"></div>
</div>
</div>
</div>
</div>
</div>


<div class="payment-option">
<div class="cart-wrapper">
<div class="cart-wrapper-header">
<div class="row">
<div class="col-10 pt-1">
<h5>Select Payment Method</h5>
</div>
<div class="col-2 text-center pt-1">
<i class="mdi mdi-close-circle close-wrapper" onClick="closewrapper();"></i>
</div>
</div>
</div>
<div class="cart-wrapper-content p-4">
<div class="pt-2">

<div id="main">
<div class="container">
<div class="accordion" id="payoptions">
<div class="card">
<div class="card-header" id="payoption_1">
<a href="#" class="btn btn-header-link" data-toggle="collapse" data-target="#debitcards" aria-expanded="true" aria-controls="debitcards"> <span class="pay-card"></span> DEBIT/CREDIT CARDS</a>
</div>
<div id="debitcards" class="collapse" aria-labelledby="payoption_1" data-parent="#payoptions">
<div class="card-body">
<p>Pay with Debit/Credit Cards!</p>
<div class="row">
<div class="col-12"><button class="btn theme_bg_yellow btn-block text-white" id="rzp-button1">PAY NOW <i class="mdi mdi-currency-inr"></i><?=round($sale_price + ($sale_price * 12.5/100));?>.00</button></div>
</div>

</div>
</div>
</div>

<!--<div class="card">-->
<!--<div class="card-header" id="payoption_2">-->
<!--<a href="#" class="btn btn-header-link collapsed" data-toggle="collapse" data-target="#payondelivery" aria-expanded="true" aria-controls="payondelivery"> <span class="cod-card"></span>  PAY ON DELIVERY</a>-->
<!--</div>-->

<!--<div id="payondelivery" class="collapse" aria-labelledby="payoption_2" data-parent="#payoptions">-->
<!--<div class="card-body">-->

<!--<p>Pay on delivery!</p>-->

<!--<div class="row">-->
<!--<div class="col-12"><button class="btn theme_bg_yellow btn-block text-white" onClick="place_cod_order();">PAY NOW <i class="mdi mdi-currency-inr"></i><?=round($sale_price + ($sale_price * 12.5/100));?>.00</button></div>-->
<!--</div>-->

<!--</div>-->
<!--</div>-->
<!--</div>-->

</div>
</div>
</div>

</div>
</div>
</div>
</div>
<input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

<script type="text/javascript">var base_url = '<?=base_url();?>';</script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/cart.js?v=1.0.1"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "rzp_live_ZtFPF6AHADCCJi", // rzp_test_jO4rC0MnRoX7ya 
    "amount": "<?=round($sale_price + ($sale_price * 12.5/100)) * 100;?>",
    "currency": "INR",
    "name": "My First Toys",
    "description": "Transaction",
    "image": "https://www.myfirstoys.com/assets/imgs/razorpay-logo-icon.jpg",
    "order_id": "",
    "handler": function(response){
		$('.processing-order').fadeIn();
		$('.payment-option').hide();
// 		finish_order_placeing(response.razorpay_payment_id);
         var csrfName = $('.txt_csrfname').attr('name'); // CSRF Token name
         var csrfHash = $('.txt_csrfname').val(); // CSRF hash
         
var userId = $("input[name='user_id[]']").map(function() { return $(this).val(); }).get();
var productValue = $("input[name='product_value[]']").map(function() { return $(this).val(); }).get();
var discount = $("input[name='discount[]']").map(function() { return $(this).val(); }).get();
var estimatedGst = $("input[name='estimated_gst[]']").map(function() { return $(this).val(); }).get();
var shipping = $("input[name='shipping[]']").map(function() { return $(this).val(); }).get();
var numberOfProducts = $("input[name='number_of_products[]']").map(function() { return $(this).val(); }).get();
var subTotal = $("input[name='sub_total[]']").map(function() { return $(this).val(); }).get();
var amount = $("input[name='amount[]']").map(function() { return $(this).val(); }).get();
var currency = $("input[name='currency[]']").map(function() { return $(this).val(); }).get();
var status = $("input[name='status[]']").map(function() { return $(this).val(); }).get();
var paymentDate = $("input[name='payment_date[]']").map(function() { return $(this).val(); }).get();
var productId = $("input[name='product_id[]']").map(function() { return $(this).val(); }).get();

            
        $.ajax({
        method: "POST",
        url: base_url+"/place-order",
        data: { 
            user_id: userId,
            payment_id: response.razorpay_payment_id,
            product_value: productValue,
            discount: discount,
            estimated_gst: estimatedGst,
            shipping: shipping,
            number_of_products: numberOfProducts,
            sub_total: subTotal,
            amount: amount,
            currency: currency,
            status: status,
            payment_date: paymentDate,
            product_id: productId,
            
           [csrfName]: csrfHash
        },
        dataType: 'json',
       
        success: function(data) {
            $('.txt_csrfname').val(response.token);
            console.log("Response from server:", data);

            // Redirect to a new page
            window.location.href=base_url+"/order-confirmed";
        },
        error: function(xhr, status, error) {
            console.error("AJAX error:", error);
        }
    });
    },
    "prefill": {
        "name": "Gaurav Kumar",
        "email": "gaurav.kumar@example.com",
        "contact": "9000090000"
    },
    "notes": {
        "address": "Razorpay Corporate Office"
    },
    "theme": {
        "color": "#f69524"
    }
};
var rzp1 = new Razorpay(options);
rzp1.on('payment.failed', function (response){
        $('.frontloader').show();
		window.location.reload();
		/*alert(response.error.code);
        alert(response.error.description);
        alert(response.error.source);
        alert(response.error.step);
        alert(response.error.reason);
        alert(response.error.metadata.order_id);
        alert(response.error.metadata.payment_id);
		*/
});
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>
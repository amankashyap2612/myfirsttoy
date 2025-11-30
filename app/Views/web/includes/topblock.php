<?php 
	function getVisIpAddr() {
      
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else {
        return $_SERVER['REMOTE_ADDR'];
    }
}
  
// Store the IP address
$vis_ip = getVisIPAddr();
  
// Display the IP address
//echo $vis_ip;


// PHP code to obtain country, city, 
// continent, etc using IP Address
  
//$ip = '52.25.109.230';
  
// Use JSON encoded string and converts
// it into a PHP variable
$ipdat = @json_decode(file_get_contents(
    "http://www.geoplugin.net/json.gp?ip=" . $vis_ip));
   
//echo 'Country Name: ' . $ipdat->geoplugin_countryName . "\n";
//echo 'City Name: ' . $ipdat->geoplugin_city . "\n";
//echo 'Continent Name: ' . $ipdat->geoplugin_continentName . "\n";
//echo 'Latitude: ' . $ipdat->geoplugin_latitude . "\n";
//echo 'Longitude: ' . $ipdat->geoplugin_longitude . "\n";
//echo 'Currency Symbol: ' . $ipdat->geoplugin_currencySymbol . "\n";
//echo 'Currency Code: ' . $ipdat->geoplugin_currencyCode . "\n";
//echo 'Timezone: ' . $ipdat->geoplugin_timezone;
   
?>
<style>
.flagstrap {
    width: auto;
}
.mainMenus li{
	display:inline-block;
	margin: 0;
	font-size: 14px;
}
.mycountry{
	float: none;
    display: inline;
    margin: 0;
}
.mainMenus {
	display: inline;
}
.mdi-chevron-down:before {
	display:none;
}
.cart-count{
	position:absolute;
	left: 45px;
	bottom:5px;
}
.crt{
	position:relative;
}
.mprm a{
	color: #676767;
}
</style>
<div class=" bg-white top-grid">
<div class="containers" style="max-width: 1280px !important;padding:0;">
<div class="row" style="align-items: center;">
<div class="col-sm-2 pl-2">
<!--<ul class="locatsec">
<li><a href="tel:01143053855"><i class="fas fa-phone-square-alt"></i> 011 4305 3855</a></li>
<li><a href="mailto:sales@myfirstoys.com"><i class="fa fa-envelope"></i> sales@myfirstoys.com</a></li>
</ul>-->
<div class="brand-logo">
<a href="<?php echo base_url();?>"><img src="<?php echo base_url();?>/assets/imgs/mft_logo_new.png" alt="My First Toys" title="My First Toys" /></a>
</div>
</div>
<div class="col-sm-3 text-center">
<div class="main-search">
    <!--<span class="input-search-field-icon"><i class="fas fa-search"></i></span>
    <input type="text" name="searchproduct" class="input-search-field" autocomplete="off"
      onfocus="this.placeholder = ''"
      onblur="this.placeholder = 'Search product'"
      placeholder="Search product">
    <span class="m-search-icon"></span>
    <div class="searchloader">Retrieving suggestions</div>
    <div class="search-result" id="searchResult"></div>-->
    <input type="text" class="input-search-field" id="keyword" placeholder="Search..."> 
    <span class="input-search-field-icon"><i class='fa fa-search'></i></span>
    </div>
</div>
<div class="col-sm-7 text-right">
<!--<div class="mynotifications"><span class="noticesno">1</span><i class="mdi mdi-bell-ring"></i></div>-->
<div class="mycountry">
<!--<div id="options" data-input-name="country2" data-selected-country="<?php if(!empty($session->get('app_country_code'))){echo $session->get('app_country_code');}else{echo 'IN';} ?>" class="country-selector">
</div>-->
<span><?php echo $ipdat->geoplugin_city.' , '.$ipdat->geoplugin_countryName;?></span>
</div>
<!--<div class="tickar-wrapper">
<div class="vwrap">
<div class="vmove">
  <div class="vitem"><i class="fas fa-shopping-bag text-danger"></i> use code MFT10 and get 10% off !</div>
  <div class="vitem"><i class="fas fa-info-circle"></i> Your shopping offers will be here!.</div>
</div>
</div>
</div>-->

<?php 
	$currVal = get_cookie('cartItems');	
	if($menus_right){ 
	      echo $menus_right;
		  echo '<li class="mprm crt"><a href="'.base_url().'/cart">';
		  if( strlen($currVal) > 0){
		    $curcartItems = unserialize(get_cookie('cartItems'));
			echo '<span class="cart-count">'.count($curcartItems).'</span>';
		  }else{
			  echo '<span class="cart-count">0</span>';
		  }
		  echo '<i class="fa-solid fa-cart-shopping"></i> Cart</a>
		  </li></ul>';
		  }?>
</div>

</div>
</div>
</div>

<div class="main float-panel" data-top="0" data-scroll="100">    
    <div class="main-menu-wrapper">
        
    <div class="containers" style="max-width: 1280px !important;padding:0;">
    <div class="row">
    <div class="col-sm-12 text-left p-0">    
	<?php if($menus_left){ echo $menus_left;}?>
    </div>
    
   <!-- <div class="col-sm-2 px-0">
    <div class="main-search">
    <span class="input-search-field-icon"><i class="fas fa-search"></i></span>
    <input type="text" name="searchproduct" class="input-search-field" autocomplete="off"
      onfocus="this.placeholder = ''"
      onblur="this.placeholder = 'Search product'"
      placeholder="Search product">
    <span class="m-search-icon"></span>
    <div class="searchloader">Retrieving suggestions</div>
    <div class="search-result" id="searchResult"></div>
    </div>
    </div>
    
    <div class="col-sm-5 text-right">
    
    </div>-->
    
    </div>
    </div>    

</div>

</div>
<?php /* *** nav closed *** */?>







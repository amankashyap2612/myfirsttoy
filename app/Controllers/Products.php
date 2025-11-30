<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\PagesModel;
use App\Models\MenuModel;
use App\Models\ProductModel;
use App\Models\ProductmetaModel;
use App\Models\CategoryModel;
use App\Models\RateReviewModel;
use App\Models\BrandModel;


class Products extends BaseController {
	
	// product filters
	public function product_filters($iscat){
		
		$db = \Config\Database::connect();
		
		$categoryModel = new CategoryModel();
		
		
		if(!empty($iscat)){
		    $WHERProd = " AND FIND_IN_SET($iscat, product_categories) ";
		}else{
			$WHERProd = "";
		}
		
		$filters = '';		
		/* product filters start */
		
		//$categories = $categoryModel->where('active_status', 1)->orderBy('cat_name', 'ASC')->findAll();
		//$filters .= '<div style="height:150px; overflow:auto"><ul class="f-list px-2">';		
		//foreach($categories as $cats):
		  //$filters .= '<li><i class="mdi mdi-chevron-right"></i> <a href="'.base_url('/products').'/'.$cats['cat_slug'].'" class="text-white">'.$cats['cat_name'].' <span>('.$cats['cat_product_count'].')</span></a></li>';
		//endforeach;
		
		$filterQry = $db->query("
		SELECT 
		(SELECT COUNT(*) FROM mft_product WHERE age_group = '0-18 Months' $WHERProd) AS AGE18,
		(SELECT COUNT(*) FROM mft_product WHERE age_group = '18-36 Months' $WHERProd) AS AGE36,
		(SELECT COUNT(*) FROM mft_product WHERE age_group = '3-5 Years' $WHERProd) AS AGE5Y,
		(SELECT COUNT(*) FROM mft_product WHERE age_group = '5-7 Years' $WHERProd) AS AGE7Y,
		(SELECT COUNT(*) FROM mft_product WHERE age_group = '7-9 Years' $WHERProd) AS AGE9Y,
		(SELECT COUNT(*) FROM mft_product WHERE age_group = '9-12 Years $WHERProd') AS AGE12Y,
		(SELECT COUNT(*) FROM mft_product WHERE age_group = '12+ Years' $WHERProd) AS AGE12P,
		(SELECT COUNT(*) FROM mft_product WHERE (sale_price BETWEEN 1 AND 250 OR product_price BETWEEN 1 AND 250) $WHERProd) AS PRICE250R,
		(SELECT COUNT(*) FROM mft_product WHERE (sale_price BETWEEN 250 AND 500 OR product_price BETWEEN 250 AND 500) $WHERProd $WHERProd) AS PRICE5H,
		(SELECT COUNT(*) FROM mft_product WHERE (sale_price BETWEEN 500 AND 1000 OR product_price BETWEEN 500 AND 1000) $WHERProd) AS PRICE1T,
		(SELECT COUNT(*) FROM mft_product WHERE (sale_price BETWEEN 1000 AND 2000 OR product_price BETWEEN 1000 AND 2000) $WHERProd) AS PRICE2T,
		(SELECT COUNT(*) FROM mft_product WHERE (sale_price BETWEEN 2000 AND 5000 OR product_price BETWEEN 2000 AND 5000) $WHERProd) AS PRICE3T,
		(SELECT COUNT(*) FROM mft_product WHERE (sale_price BETWEEN 5000 AND 15000 OR product_price BETWEEN 5000 AND 15000) $WHERProd) AS PRICE5TP,
		(SELECT COUNT(*) FROM mft_product WHERE (discounts BETWEEN '1' AND '10') $WHERProd) AS DISC10,
		(SELECT COUNT(*) FROM mft_product WHERE (discounts BETWEEN '10' AND '20') $WHERProd) AS DISC20,
		(SELECT COUNT(*) FROM mft_product WHERE (discounts BETWEEN '20' AND '30') $WHERProd) AS DISC30,
		(SELECT COUNT(*) FROM mft_product WHERE (discounts BETWEEN '30' AND '40') $WHERProd) AS DISC40,
		(SELECT COUNT(*) FROM mft_product WHERE (discounts BETWEEN '40' AND '90') $WHERProd) AS DISC40P,
		(SELECT COUNT(*) FROM mft_product WHERE gender = 'Unisex' $WHERProd) AS GENUNISEX,
		(SELECT COUNT(*) FROM mft_product WHERE gender = 'Boys' $WHERProd) AS GENBOY,
		(SELECT COUNT(*) FROM mft_product WHERE gender = 'Girls' $WHERProd) AS GENGIRL,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Red' $WHERProd) AS COL_Red,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Green' $WHERProd) AS COL_Green,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Blue' $WHERProd) AS COL_Blue,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'White' $WHERProd) AS COL_White,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Yellow' $WHERProd) AS COL_Yellow,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Orange' $WHERProd) AS COL_Orange,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Brown' $WHERProd) AS COL_Brown,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Black' $WHERProd) AS COL_Black,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Beige' $WHERProd) AS COL_Beige,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Purple' $WHERProd) AS COL_Purple,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Maroon' $WHERProd) AS COL_Maroon,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Cream' $WHERProd) AS COL_Cream,
		(SELECT COUNT(*) FROM mft_product WHERE product_color = 'Multicolor' $WHERProd) AS COL_Multi,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Barbie' $WHERProd) AS BRAND1,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Workshop' $WHERProd) AS BRAND2,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Disney' $WHERProd) AS BRAND3,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Fisherprice' $WHERProd) AS BRAND4,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Funskool' $WHERProd) AS BRAND5,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Hasbro' $WHERProd) AS BRAND6,
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Hasbrogaming' $WHERProd) AS BRAND7,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Hotwheels' $WHERProd) AS BRAND8,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Leapfrog' $WHERProd) AS BRAND9,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Lego' $WHERProd) AS BRAND10,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Mattel' $WHERProd) AS BRAND11,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Mga' $WHERProd) AS BRAND12,
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Nerf' $WHERProd) AS BRAND13,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Nintendo' $WHERProd) AS BRAND14,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Playdoh' $WHERProd) AS BRAND15,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Playmobil' $WHERProd) AS BRAND16,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Playskool' $WHERProd) AS BRAND17,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Vtech' $WHERProd) AS BRAND18,
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Americangirl' $WHERProd) AS BRAND19,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Babyeinstein' $WHERProd) AS BRAND20,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Crayola' $WHERProd) AS BRAND21,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Pawpatrol' $WHERProd) AS BRAND22,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Schleich' $WHERProd) AS BRAND23,	
		(SELECT COUNT(*) FROM mft_product WHERE product_brand = 'Tonka' $WHERProd) AS BRAND24,
		( SELECT COUNT(*) FROM mft_product WHERE is_exclusive = 'Yes' $WHERProd) AS PREMIUM FROM mft_product
		");
	    $filts = $filterQry->getResult();
		
		
		//brand filter on load

//$brandurl='';	

//if(isset($_GET['brand'])){ 
//if($_GET['brand'] == 'Nerf'){
	//$brandurl = checked="checked";
//}
//}

		//$filters .= '</ul></div><hr class="filter_div">';
$age1='';$age2='';$age3='';$age4='';$age5='';$age6='';$age7='';	

if(isset($_GET['age'])){ 
if($_GET['age'] == '0-18 Months'){
	$age1 = "checked";
}
if($_GET['age'] == '18-36 Months'){
	$age2 = "checked";
}
if($_GET['age'] == '3-5 Years'){
	$age3 = "checked";
}
if($_GET['age'] == '5-7 Years'){
	$age4 = "checked";
}
if($_GET['age'] == '7-9 Years'){
	$age5 = "checked";
}
if($_GET['age'] == '9-12 Years'){
	$age6 = "checked";
}
if($_GET['age'] == '12 Years'){
	$age7 = "checked";
}
}


		$filters .= '<div class="p-2 mb-2 R13_42">AGE <span class="clearFilters">Clear</span></div>
		<ul class="f-list px-2">
		<li><input type="checkbox" '.$age1.'  name="ages" value="0-18 Months" class="filters"> 0-18 Months <span>('.$filts[0]->AGE18.')</span></li>
		<li><input type="checkbox"  '.$age2.'  name="ages" value="18-36 Months" class="filters"> 18-36 Months <span>('.$filts[0]->AGE36.')</span></li>
		<li><input type="checkbox" '.$age3.'   name="ages" value="3-5 Years" class="filters"> 3-5 Years <span>('.$filts[0]->AGE5Y.')</span></li>
		<li><input type="checkbox" '.$age4.' name="ages" value="5-7 Years" class="filters"> 5-7 Years <span>('.$filts[0]->AGE7Y.')</span></li>
		<li><input type="checkbox" '.$age5.'  name="ages" value="7-9 Years" class="filters"> 7-9 Years <span>('.$filts[0]->AGE9Y.')</span></li>
		<li><input type="checkbox" '.$age6.'  name="ages" value="9-12 Years" class="filters"> 9-12 Years <span>('.$filts[0]->AGE12Y.')</span></li>
		<li><input type="checkbox" '.$age7.'  name="ages" value="12 Years" class="filters"> 12+ Years <span>('.$filts[0]->AGE12P.')</span></li>
		</ul>
		
		<hr class="filter_div">';
		
		$price1='';$price2='';$price3='';$price4='';$price5='';$price6=''; 
		if(isset($_GET['price'])){ 
        if($_GET['price'] == '1-250'){
	    $price1 = "checked";
        }
		if($_GET['price'] == '250-500'){
	    $price2 = "checked";
        }
		if($_GET['price'] == '500-1000'){
	    $price3 = "checked";
        }
		if($_GET['price'] == '1000-2000'){
	    $price4 = "checked";
        }
		if($_GET['price'] == '2000-5000'){
	    $price5 = "checked";
        }
		if($_GET['price'] == '5000 and above'){
	    $price6 = "checked";
        }
		}
		$filters .= '<div class="p-2 mb-2 R13_42">PRICE <span class="clearFilters">Clear</span></div>
		<ul class="f-list px-2">
		<li><input type="checkbox" '.$price1.' name="prices" value="1-250" class="filters"> <i class="mdi mdi-currency-inr"></i> 0 to 250 <span>('.$filts[0]->PRICE250R.')</span></li>
		<li><input type="checkbox"  '.$price2.' name="prices" value="250-500" class="filters"> <i class="mdi mdi-currency-inr"></i> 250 to 500 <span>('.$filts[0]->PRICE5H.')</span></li>
		<li><input type="checkbox" '.$price3.' name="prices" value="500-1000" class="filters"> <i class="mdi mdi-currency-inr"></i> 500 to 1000 <span>('.$filts[0]->PRICE1T.')</span></li>
		<li><input type="checkbox" '.$price4.' name="prices" value="1000-2000" class="filters"> <i class="mdi mdi-currency-inr"></i> 1000 to 2000 <span>('.$filts[0]->PRICE2T.')</span></li>
		<li><input type="checkbox" '.$price5.' name="prices" value="2000-5000" class="filters"> <i class="mdi mdi-currency-inr"></i> 2000 to 5000 <span>('.$filts[0]->PRICE3T.')</span></li>
		<li><input type="checkbox" '.$price6.' name="prices" value="5000-25000" class="filters"> <i class="mdi mdi-currency-inr"></i> 5000 and above <span>('.$filts[0]->PRICE5TP.')</span></li>
		</ul>
		
		<hr class="filter_div">
		
		<div class="p-2 mb-2 R13_42">DISCOUNT</div>
		<ul class="f-list px-2">
		<li><input type="checkbox" name="discounts" value="1-10" class="filters"> Upto 10% <span>('.$filts[0]->DISC10.')</span></li>
		<li><input type="checkbox" name="discounts" value="10-20" class="filters"> 10%-20% <span>('.$filts[0]->DISC20.')</span></li>
		<li><input type="checkbox" name="discounts" value="20-30" class="filters"> 20%-30% <span>('.$filts[0]->DISC30.')</span></li> 
		<li><input type="checkbox" name="discounts" value="30-40" class="filters"> 30%-40% <span>('.$filts[0]->DISC40.')</span></li>
		<li><input type="checkbox" name="discounts" value="40-90" class="filters"> More than 40% <span>('.$filts[0]->DISC40P.')</span></li>
		</ul>
		
		<hr class="filter_div">';
		
		$brand1='';$brand2='';$brand3='';$brand4='';$brand5='';$brand6='';$brand7='';$brand8='';$brand9='';$brand10='';$brand11='';$brand12='';$brand13='';$brand14='';$brand15='';$brand16='';$brand17='';$brand18='';$brand19='';$brand20='';$brand21='';$brand22='';$brand23='';$brand24='';

        if(isset($_GET['brand'])){ 
        if($_GET['brand'] == 'Barbie'){
	    $brand1 = "checked";
        }
        if($_GET['brand'] == 'Workshop'){
	    $brand2 = "checked";
        }
        if($_GET['brand'] == 'Disney'){
	    $brand3 = "checked";
        }
        if($_GET['brand'] == 'Fisherprice'){
	    $brand4 = "checked";
        }
        if($_GET['brand'] == 'Funskool'){
	    $brand5 = "checked";
        }
		if($_GET['brand'] == 'Hasbro'){
	    $brand6 = "checked";
        }
        if($_GET['brand'] == 'Hasbrogaming'){
	    $brand7 = "checked";
        }
        if($_GET['brand'] == 'Hotwheels'){
	    $brand8 = "checked";
        }
        if($_GET['brand'] == 'Leapfrog'){
	    $brand9 = "checked";
        }
        if($_GET['brand'] == 'Lego'){
	    $brand10 = "checked";
        }
		if($_GET['brand'] == 'Mattel'){
	    $brand11 = "checked";
        }
        if($_GET['brand'] == 'Mga'){
	    $brand12 = "checked";
        }
        if($_GET['brand'] == 'Nerf'){
	    $brand13 = "checked";
        }
        if($_GET['brand'] == 'Nintendo'){
	    $brand14 = "checked";
        }
        if($_GET['brand'] == 'Playdoh'){
	    $brand15 = "checked";
        }
		if($_GET['brand'] == 'Playmobil'){
	    $brand16 = "checked";
        }
        if($_GET['brand'] == 'Playskool'){
	    $brand17 = "checked";
        }
        if($_GET['brand'] == 'Vtech'){
	    $brand18 = "checked";
        }
        if($_GET['brand'] == 'Americangirl'){
	    $brand19 = "checked";
        }
        if($_GET['brand'] == 'Babyeinstein'){
	    $brand20 = "checked";
        }
		if($_GET['brand'] == 'Crayola'){
	    $brand21 = "checked";
        }
        if($_GET['brand'] == 'Pawpatrol'){
	    $brand22 = "checked";
        }
        if($_GET['brand'] == 'Schleich'){
	    $brand23 = "checked";
        }
        if($_GET['brand'] == 'Tonka'){
	    $brand24 = "checked";
        }
        }

	    $filters .= '<div class="p-2 mb-2 R13_42">BRANDS <span class="clearFilters">Clear</span></div>
		<ul class="f-list px-2">
		
	    <li><input type="checkbox" '.$brand1.' name="fbrands" value="Barbie" class="filters"> Barbie <span>('.$filts[0]->BRAND1.')</span></li>
		<li><input type="checkbox" '.$brand2.' name="fbrands" value="Workshop" class="filters"> Workshop <span>('.$filts[0]->BRAND2.')</span></li>
		<li><input type="checkbox" '.$brand3.' name="fbrands" value="Disney" class="filters"> Disney<span>('.$filts[0]->BRAND3.')</span></li>
		<li><input type="checkbox" '.$brand4.' name="fbrands" value="Fisher Price" class="filters"> Fisher Price <span>('.$filts[0]->BRAND4.')</span></li>
		<li><input type="checkbox" '.$brand5.' name="fbrands" value="Funskool" class="filters"> Funskool <span>('.$filts[0]->BRAND5.')</span></li>
		<li><input type="checkbox" '.$brand6.' name="fbrands" value="Hasbro" class="filters"> Hasbro <span>('.$filts[0]->BRAND6.')</span></li>
		<li><input type="checkbox" '.$brand7.' name="fbrands" value="Hasbrogaming" class="filters"> Hasbrogaming <span>('.$filts[0]->BRAND7.')</span></li>
		<li><input type="checkbox" '.$brand8.' name="fbrands" value="Hotwheels" class="filters"> Hotwheels<span>('.$filts[0]->BRAND8.')</span></li>
		<li><input type="checkbox" '.$brand9.' name="fbrands" value="Leapfrog" class="filters"> Leapfrog <span>('.$filts[0]->BRAND9.')</span></li>
		<li><input type="checkbox" '.$brand10.' name="fbrands" value="Lego" class="filters"> Lego <span>('.$filts[0]->BRAND10.')</span></li>
		<li><input type="checkbox" '.$brand11.' name="fbrands" value="Mattel" class="filters"> Mattel <span>('.$filts[0]->BRAND11.')</span></li>
		<li><input type="checkbox" '.$brand12.' name="fbrands" value="Mga" class="filters"> Mga <span>('.$filts[0]->BRAND12.')</span></li>
		<li><input type="checkbox" '.$brand13.' name="fbrands" value="Nerf" class="filters"> Nerf<span>('.$filts[0]->BRAND13.')</span></li>
		<li><input type="checkbox" '.$brand14.' name="fbrands" value="Nintendo" class="filters"> Nintendo <span>('.$filts[0]->BRAND14.')</span></li>
		<li><input type="checkbox" '.$brand15.' name="fbrands" value="Playdoh" class="filters"> Playdoh <span>('.$filts[0]->BRAND15.')</span></li>
		<li><input type="checkbox" '.$brand16.' name="fbrands" value="Playmobil" class="filters"> Playmobil <span>('.$filts[0]->BRAND16.')</span></li>
		<li><input type="checkbox" '.$brand17.' name="fbrands" value="Playskool" class="filters"> Playskool<span>('.$filts[0]->BRAND17.')</span></li>
		<li><input type="checkbox" '.$brand18.' name="fbrands" value="Vtech" class="filters"> Vtech <span>('.$filts[0]->BRAND18.')</span></li>
		<li><input type="checkbox" '.$brand19.' name="fbrands" value="Americangirl" class="filters"> Americangirl <span>('.$filts[0]->BRAND19.')</span></li>
		<li><input type="checkbox" '.$brand20.' name="fbrands" value="Babyeinstein" class="filters"> Babyeinstein <span>('.$filts[0]->BRAND20.')</span></li>
		<li><input type="checkbox" '.$brand21.' name="fbrands" value="Crayola" class="filters"> Crayola <span>('.$filts[0]->BRAND21.')</span></li>
		<li><input type="checkbox" '.$brand22.' name="fbrands" value="Pawpatrol" class="filters"> Pawpatrol<span>('.$filts[0]->BRAND22.')</span></li>
		<li><input type="checkbox" '.$brand23.' name="fbrands" value="Schleich" class="filters"> Schleich <span>('.$filts[0]->BRAND23.')</span></li>
		<li><input type="checkbox" '.$brand24.' name="fbrands" value="Tonka" class="filters"> Tonka <span>('.$filts[0]->BRAND24.')</span></li>
		</ul>
		
		<hr class="filter_div">
		
		<div class="p-2 mb-2 R13_42">GENDER <span class="clearFilters">Clear</span></div>
		<ul class="f-list px-2">
		<li><input type="checkbox" name="gender" value="Unisex" class="filters"> Unisex <span>('.$filts[0]->GENUNISEX.')</span></li>
		<li><input type="checkbox" name="gender" value="Boys" class="filters"> Boy <span>('.$filts[0]->GENBOY.')</span></li>
		<li><input type="checkbox" name="gender" value="Girls" class="filters"> Girl <span>('.$filts[0]->GENGIRL.')</span></li>
		</ul>
		
		<hr class="filter_div">
		
		<div class="p-2 mb-2 R13_42">COLORS <span class="clearFilters">Clear</span></div>
		<div style="height:200px; overflow:auto">
		<ul class="f-list px-2">
		<li><input type="checkbox" name="colors" value="Red" class="filters"> <span class="red colors-icn"></span> Red <span>('.$filts[0]->COL_Red.')</span></li>
		<li><input type="checkbox" name="colors" value="Green" class="filters"> <span class="green colors-icn"></span> Green <span>('.$filts[0]->COL_Green.')</span></li>
		<li><input type="checkbox" name="colors" value="Blue" class="filters"> <span class="blue colors-icn"></span> Blue <span>('.$filts[0]->COL_Blue.')</span></li>
		<li><input type="checkbox" name="colors" value="White" class="filters"> <span class="White colors-icn"></span> White <span>('.$filts[0]->COL_White.')</span></li>
		<li><input type="checkbox" name="colors" value="Yellow" class="filters"> <span class="Yellow colors-icn"></span> Yellow <span>('.$filts[0]->COL_Yellow.')</span></li>
		<li><input type="checkbox" name="colors" value="Orange" class="filters"> <span class="Orange colors-icn"></span> Orange <span>('.$filts[0]->COL_Orange.')</span></li>
		<li><input type="checkbox" name="colors" value="Brown" class="filters"> <span class="Brown colors-icn"></span> Brown <span>('.$filts[0]->COL_Brown.')</span></li>
		<li><input type="checkbox" name="colors" value="Black" class="filters"> <span class="Black colors-icn"></span> Black <span>('.$filts[0]->COL_Black.')</span></li>
		<li><input type="checkbox" name="colors" value="Beige" class="filters"> <span class="Beige colors-icn"></span> Beige <span>('.$filts[0]->COL_Beige.')</span></li>
		<li><input type="checkbox" name="colors" value="Purple" class="filters"> <span class="Purple colors-icn"></span> Purple <span>('.$filts[0]->COL_Purple.')</span></li>
		<li><input type="checkbox" name="colors" value="Maroon" class="filters"> <span class="Maroon colors-icn"></span> Maroon <span>('.$filts[0]->COL_Maroon.')</span></li>
		<li><input type="checkbox" name="colors" value="Cream" class="filters"> <span class="Cream colors-icn"></span>Cream <span>('.$filts[0]->COL_Cream.')</span></li>
		<li><input type="checkbox" name="colors" value="Multicolor" class="filters"> <span class="multicolor colors-icn"></span> Multi Color <span>('.$filts[0]->COL_Multi.')</span></li>
		</ul>
		
		</div>
		<hr class="filter_div">
		
		<div class="p-2 mb-2 R13_42">PREMIUM </div>
		<ul class="f-list px-2">
		<li><input type="checkbox" name="premium" value="premium" class="filters"> Premium Products <span>('.$filts[0]->PREMIUM.')</span></li>
		</ul>
		
		<hr class="filter_div">
		
		<div class="p-2 mb-2 R13_42">AVAILABILITY </div>
		<ul class="f-list px-2">
		<li><input type="checkbox" name="exclude" value="exclude" class="filters"> <small><span>Exclude out of stock items</span></small></li>
		</ul>';		
		/* product filters start */
		
		return $filters;
	}
	
	
	public function index(){
	  	//$age =  $_GET['age'];
		helper('cookie', 'url');
		$pagesModel = new PagesModel();
		$menuModel = new MenuModel();		
		$this->productModel = new ProductModel();
		$this->categoryModel = new CategoryModel();
		
		helper('devices_helper');
		helper('cookie', 'url');
		
		// desktop view
		if( device() == 1){ 
			
		
		// get page meta
		$pages = $pagesModel->where('page_slug', 'products')->first();		
		$data = [ 
		     'total_products' => $this->productModel->countAll(),
			 'products' => $this->productModel->paginate(18),
			 'pager' => $this->productModel->pager,
			 'menus_left' => $menuModel->mainMenusLeft(),
			 'menus_right' => $menuModel->mainMenusRight(),
			 'pages' => $pages,
			 'mYfilters' => $this->product_filters(''),
			 'current_category' => 'ALL PRODUCTS',
			 'curr_category_slug' => 'products',
			 'categoryModel' => $this->categoryModel
		];
		
		echo view('web/includes/header',$data);
		echo view('web/product_list',$data);
		echo view('web/includes/footer');
		}
		
		else{
		    $pages = $pagesModel->where('page_slug', 'products')->first();		
		$data = [ 
		     'total_products' => $this->productModel->countAll(),
			 'products' => $this->productModel->paginate(18),
			 'pager' => $this->productModel->pager,
			 'menus_left' => $menuModel->mainMenusLeft(),
			 'menus_right' => $menuModel->mainMenusRight(),
			 'pages' => $pages,
			 'mYfilters' => $this->product_filters(''),
			 'current_category' => 'ALL PRODUCTS',
			 'curr_category_slug' => 'products',
			 'categoryModel' => $this->categoryModel
		];
		
		    echo view('web/includes/responsive_header',$data);
			echo view('web/product_list',$data);
			echo view('web/includes/responsive_footer');
		}
					
	}
	
	
	public function loadMoreProducts(){
		
		$this->categoryModel = new CategoryModel();
		$record_pr_page = 18; 
		$pageno = $this->request->getVar('page');
		$offset = ($pageno-1) * $record_pr_page;
				
		$data = [
		      'products' => $this->fetchData($record_pr_page,$offset),
		      'categoryModel' => $this->categoryModel
		];
		
		return view('web/load_more_product', $data);
		
	}
	
	
	
	function fetchData($record_pr_page,$offset){
		
		$db = new ProductModel();
		$categoryModel = new CategoryModel();		
		
		$catlist = $this->request->getVar('catlist'); 		
		$shortby = $this->request->getVar('shortby');
		$ages = $this->request->getVar('ages');
		$prices = $this->request->getVar('prices');
		$discounts = $this->request->getVar('discounts');
		$brands = $this->request->getVar('brands');
		$gender = $this->request->getVar('gender');
		$colors = $this->request->getVar('colors');		
		$premium = $this->request->getVar('premium');
		$exclude = $this->request->getVar('exclude');
		
		if(!empty($catlist)){ 
		    $getcatid = $categoryModel->where('cat_slug', $catlist)->first();
		    $category = $getcatid['catid'];
			$Where = " FIND_IN_SET($category, product_categories) AND product_status = 1 ";
		}else{
			$Where = " product_status = 1 ";
		}		
		
		// AGES FILTERS
		if(!empty($ages)){
			
			$ages_ary = explode(',', $ages);
			$i=0;
			foreach($ages_ary as $age){				
				if($age == '12 Years'){echo $age='12+ Years';}else{$age = $age;}
				$i++;
				if($i == 1){				    
					$Where .= " AND age_group = '$age' ";
				}else{
					$Where .= " OR age_group = '$age' ";
				}
				
			}
		};
		
		// PRICE FILTERS
        if(!empty($prices)){
			
			$prices_ary = explode(',', $prices);
			$i=0;
			foreach($prices_ary as $price){
				
				$i++;
				list ($one, $two) = explode('-', $price);
				if($i == 1){				    
					$Where .= " AND (sale_price BETWEEN '$one' AND '$two' OR product_price BETWEEN '$one' AND '$two') ";
				}else{
					$Where .= " OR (sale_price BETWEEN '$one' AND '$two' OR product_price BETWEEN '$one' AND '$two') ";
				}
				
			}
		};						
		
		// DISCOUNTS FILTERS
		if(!empty($discounts)){
			
			$discounts_ary = explode(',', $discounts);
			$i=0;
			foreach($discounts_ary as $discount){
				
				$i++;
				list ($disone, $distwo) = explode('-', $discount);
				if($i == 1){
				    $Where .= " AND (discounts BETWEEN '$disone' AND '$distwo') ";
				}else{
					$Where .= " OR (discounts BETWEEN '$disone' AND '$distwo') ";
				}
				
			}
		};
		
		// BRAND FILTERS
		if(!empty($brands)){
			
			$brand_ary = explode(',', $brands);
			$i=0;
			foreach($brand_ary as $brand){
				
				$i++;
				if($i == 1){
				    $Where .= " AND product_brand = '$brand' ";
				}else{
					$Where .= " OR product_brand = '$brand' ";
				}
				
			}
		};
		
		// GENDERS FILTERS
		if(!empty($gender)){
			
			$gender_ary = explode(',', $gender);
			$i=0;
			foreach($gender_ary as $gend){
				
				$i++;
				if($i == 1){
				    $Where .= " AND gender = '$gend' ";
				}else{
					$Where .= " OR gender = '$gend' ";
				}
				
			}
		};	
		
		// COLORS FILTERS
		if(!empty($colors)){
			
			$colors_ary = explode(',', $colors);
			$i=0;
			foreach($colors_ary as $color){
				
				$i++;
				if($i == 1){
				    $Where .= " AND product_color = '$color' ";
				}else{
					$Where .= " OR product_color = '$color' ";
				}
				
			}
		};	
		
		// PREMIUM FILTERS
		if(!empty($premium)){
			
			$Where .= " AND is_exclusive = 'Yes' ";
			
		};
		
		// EXCLUDE OUT OF STOCK FILTERS
		if(!empty($exclude)){
			
			$Where .= " AND available_stock > 0 ";
			
		};
		
		
		// ************************** RETURN RESULTS *************************** //
		
		//echo $Where;
			
		$query = $db->query("SELECT * FROM mft_product WHERE $Where ORDER By RAND() LIMIT $offset, $record_pr_page");
		return $query->getResult();
	}	
	
	
	
	public function view($page){		
		 
		helper('cookie', 'url');
		$db = \Config\Database::connect();
		$pagesModel = new PagesModel();
		$menuModel = new MenuModel();		
		$this->productModel = new ProductModel();
		$categoryModel = new CategoryModel(); 
		
		helper('devices_helper');
		helper('cookie', 'url');
		
		// desktop view
		if( device() == 1){ 

		// get page meta
		$pages = $categoryModel->where('cat_slug', $page)->first();
		
		if(!empty($pages['cat_meta_title'])){$title = $pages['cat_meta_title'];}else{$title = $pages['cat_name'];}
		
		$catMeta = ['page_title'=> $title, 'page_meta_description'=>$pages['cat_meta_desc'], 'page_meta_keyword'=>$pages['cat_meta_keyword'], ];
				
		$category = $pages['catid'];
		
		$qrygetcats = $db->query("SELECT pid FROM mft_product WHERE FIND_IN_SET($category, product_categories)");
		$total_products = $qrygetcats->getNumRows();
		
		$getProds = $db->query("SELECT * FROM mft_product WHERE FIND_IN_SET($category, product_categories)");
		$products = $getProds->getResult();	
		
		// you may also like list
		$getrelatedProds = $db->query("SELECT * FROM mft_product WHERE product_categories = '19,62' ORDER BY RAND()");
		$relatedprods = $getrelatedProds->getResult();
	
		
		$relatedProducts = '';
		if($relatedprods){
			
			$i=0;
			foreach($relatedprods as $prod): $i++;
			if($i==1){$active = 'active';}else{$active = '';}
			$prodImages = explode(',', rtrim($prod->product_images,','));
			
			// get related category primary
			$catid = explode(',', $prod->product_categories);
            $firstId = trim($catid[0]); 
        
		
		    $parent_category = $categoryModel->where('catid', $firstId);
		    
		
			$relatedProducts .= '<div class="item">
			<div class="otherImages">
			<div class="prod-thumb">
			<a href="'.base_url().'/products/story-books/'.$prod->cus_product_slug.'">
			<img src="'.base_url().'/uploads/products/thumbnails/'.$prodImages[0].'" alt="'.$prod->product_name.'" class="mx-auto d-block" />
			</a>
			</div>
			<div class="prod-name">'.$prod->product_name.'</div>
			<div class="prod-prices">
			<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$prod->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$prod->product_price.'</span> <span class="discounts">(SAVE '.$prod->discounts.'%)</span>
			</div>
			</div>
			</div>';
          
          endforeach;
          
         };
		 
		
		
		// brand product bought together
		$brand = $product['product_brand'];
		$getrelatedProds = $db->query("SELECT*, SUBSTRING_INDEX(product_categories, ',', -1) as newcatid FROM mft_product INNER JOIN mft_product_category ON mft_product.product_categories = mft_product_category.catid WHERE product_brand = '$brand' ORDER BY RAND();");
		$relatedprods = $getrelatedProds->getResult();
		
		$boutProducts = '';
		if($relatedprods){
			$i=0;
			foreach($relatedprods as $prod): $i++;
			if($i==1){$active = 'active';}else{$active = '';}
			$prodImages = explode(',', rtrim($prod->product_images,','));
			$boutProducts .= '<div class="item">
			<div class="otherImages">
			<div class="prod-thumb">
			<a href="'.base_url().'/products/'.$prod->cat_slug.'/'.$prod->cus_product_slug.'">
			<img src="'.base_url().'/uploads/products/thumbnails/'.$prodImages[0].'" alt="'.$prod->product_name.'" />
			</a></div>
			<div class="prod-name">'.$prod->product_name.'</div>
			<div class="prod-prices">
			<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$prod->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$prod->product_price.'</span> <span class="discounts">(SAVE '.$prod->discounts.'%)</span>
			</div>
			</div>
			</div>';
          
          endforeach;
          
         };
		
		$data = [ 
		     'total_products' => $total_products,
			 'products' => $products,
			 'pager' => $this->productModel->pager,
			 'menus_left' => $menuModel->mainMenusLeft(),
			 'menus_right' => $menuModel->mainMenusRight(),
			 'pages' => $catMeta,
			 'mYfilters' => $this->product_filters($category),
			 'current_category' => $pages['cat_name'],
			 'curr_category_slug' => $pages['cat_slug'],
			 'relatedProducts' => $relatedProducts,
			 'boutProducts' => $boutProducts
			 ];
		
		echo view('web/includes/header',$data);
		echo view('web/product_list',$data);
		echo view('web/includes/footer');		
		
	}
	else{
	    // get page meta
		$pages = $categoryModel->where('cat_slug', $page)->first();
		
		if(!empty($pages['cat_meta_title'])){$title = $pages['cat_meta_title'];}else{$title = $pages['cat_name'];}
		
		$catMeta = ['page_title'=> $title, 'page_meta_description'=>$pages['cat_meta_desc'], 'page_meta_keyword'=>$pages['cat_meta_keyword'], ];
				
		$category = $pages['catid'];
		
		$qrygetcats = $db->query("SELECT pid FROM mft_product WHERE FIND_IN_SET($category, product_categories)");
		$total_products = $qrygetcats->getNumRows();
		
		$getProds = $db->query("SELECT * FROM mft_product WHERE FIND_IN_SET($category, product_categories)");
		$products = $getProds->getResult();	
		
		$data = [ 
		     'total_products' => $total_products,
			 'products' => $products,
			 'pager' => $this->productModel->pager,
			 'menus_left' => $menuModel->mainMenusLeft(),
			 'menus_right' => $menuModel->mainMenusRight(),
			 'pages' => $catMeta,
			 'mYfilters' => $this->product_filters($category),
			 'current_category' => $pages['cat_name'],
			 'curr_category_slug' => $pages['cat_slug'],
			 'relatedProducts' => $relatedProducts,
			 'boutProducts' => $boutProducts
			 ];
		
		echo view('web/includes/responsive_header',$data);
			echo view('web/product_list',$data);
			echo view('web/includes/responsive_footer');		
		
	}
	
	}
	
	
	
	
	
	// SINGLE PRODUCT PAGE
	
	public function single_product_view($categoryslug,$productslug){
		
		$db = \Config\Database::connect();
		$menuModel = new MenuModel();		
		$productModel = new ProductModel();
		$categoryModel = new CategoryModel();

		helper('devices_helper');
		helper('cookie', 'url');
		
		
		
		// get product info		
		$product = $productModel->where('cus_product_slug', $productslug)->first();
        
        $builder = $db->table('mft_rate_reviews');
        $builder->select('mft_users.user_firstname, mft_users.user_lastname, mft_rate_reviews.*');
        $builder->join('mft_users', 'mft_rate_reviews.user_id = mft_users.user_id');
        $builder->where('mft_rate_reviews.product_id', $product['pid']);
        $builder->where('mft_rate_reviews.status', 'active');
        $query = $builder->get();
        
        $reviews = $query->getResult();
		
		
		if(!empty($product['meta_title'])){$title = $product['meta_title'];}else{$title = $product['product_name'];}		
		$productMeta = ['page_title'=> $title, 'page_meta_description'=>$product['meta_description'], 'page_meta_keyword'=>$product['meta_keywords'], ];
				
		// get related category primary
		$catid = explode(',', $product['product_categories'])[0];
		$parent_category = $categoryModel->where('catid', $catid)->first();
		
		// get related category secondary
		$catidsecond = explode(',', $product['product_categories'])[1];
		$secondary_category = $categoryModel->where('catid', $catidsecond)->first();
		
		
		
		
		// you may also like list
		$getrelatedProds = $db->query("SELECT * FROM mft_product WHERE FIND_IN_SET($catid, product_categories) ORDER BY RAND() LIMIT 8");
		$relatedprods = $getrelatedProds->getResult();
		
		$relatedProducts = '';
		if($relatedprods){
			
			$i=0;
			foreach($relatedprods as $prod): $i++;
			if($i==1){$active = 'active';}else{$active = '';}
			$prodImages = explode(',', rtrim($prod->product_images,','));
			$relatedProducts .= '<div class="item">
			<div class="otherImages">
			<div class="prod-thumb">
			<a href="'.base_url().'/products/'.$secondary_category['cat_slug'].'/'.$prod->cus_product_slug.'">
			<img src="'.base_url().'/uploads/products/thumbnails/'.$prodImages[0].'" alt="'.$prod->product_name.'" class="mx-auto d-block" />
			</a>
			</div>
			<div class="prod-name">'.$prod->product_name.'</div>
			<div class="prod-prices">
			<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$prod->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$prod->product_price.'</span> <span class="discounts">(SAVE '.$prod->discounts.'%)</span>
			</div>
			</div>
			</div>';
          
          endforeach;
          
         };
		 
		
		
		// brand product bought together
		$brand = $product['product_brand'];
		$getrelatedProds = $db->query("SELECT * FROM mft_product WHERE product_brand = '$brand' ORDER BY RAND() LIMIT 8");
		$relatedprods = $getrelatedProds->getResult();
		
		$boutProducts = '';
		if($relatedprods){
			$i=0;
			foreach($relatedprods as $prod): $i++;
			if($i==1){$active = 'active';}else{$active = '';}
			$prodImages = explode(',', rtrim($prod->product_images,','));
			$boutProducts .= '<div class="item">
			<div class="otherImages">
			<div class="prod-thumb">
			<a href="'.base_url().'/products/'.$secondary_category['cat_slug'].'/'.$prod->cus_product_slug.'">
			<img src="'.base_url().'/uploads/products/thumbnails/'.$prodImages[0].'" alt="'.$prod->product_name.'" />
			</a></div>
			<div class="prod-name">'.$prod->product_name.'</div>
			<div class="prod-prices">
			<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$prod->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$prod->product_price.'</span> <span class="discounts">(SAVE '.$prod->discounts.'%)</span>
			</div>
			</div>
			</div>';
          
          endforeach;
          
         };
		 
		 
		 // create combo tabs
		 $comboTabs = '';
		 
		 $currpid = $product['pid'];
		 // combo parent
		 $getParent = $db->query("SELECT * FROM mft_product WHERE pid = '$currpid'");
		 $resparent = $getParent->getResult();
		 
		 // combo part
		 $getcombos = $db->query("SELECT * FROM mft_product WHERE pid != '$currpid' ORDER BY RAND() LIMIT 4");
		 $results = $getcombos->getResult();
		 
		 $totalrows = count($results);
		 
		 if($totalrows == 4){
		     $numOfcomb = 4;
		 }elseif($totalrows == 3){
			 $numOfcomb = 3;
		 }elseif($totalrows == 2){
			 $numOfcomb = 2;
		 }else{
			 $numOfcomb = 1;
		 };
			 
		 if($totalrows > 1){
		 
		  $comboTabs .= '<div id="comboTabs" class="container">	
		  <ul class="nav nav-pills">';
		  
		       $i = 1;
			   while($i <= $numOfcomb){
			   if($i == 1){$activeTab = 'active';}else{$activeTab='';}			   
			   $comboTabs .= '<li><a href="#tb'.$i.'a" data-toggle="tab" class="'.$activeTab.'">COMBO '.$i.'</a></li>';			   
			   $i++;
			   }
		  
		  $comboTabs .= '</ul>';		  
		  $comboTabs .= '<div class="tab-content clearfix">';		  
		  
		  $s = 1;
		  while($s <= $numOfcomb){
			  
		      if($s == 1){$active = 'active';}else{$active='';}		  
			  $comboTabs .= '<div class="tab-pane '.$active.'" id="tb'.$s.'a"><div class="row flxalign">';
			  
			    // combo 1
				if($s == 1){
				
					$img1 = explode(',', rtrim($resparent[0]->product_images,','));
					$img2 = explode(',', rtrim($results[0]->product_images,','));
					$comboTabs .= '
					<div class="col-md-3 fff">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img1[0].'" alt="'.$resparent[0]->product_name.'" class="img-fluid">
					<div class="combname">'.$resparent[0]->product_name.'</div>
					<div class="combprices">'; 
					
					if($resparent[0]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$resparent[0]->sale_price.'</span>';
						 $comboTabs .= '<span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price.'</span>';
						 $comboTabs .= '<span class="discounts">(Save '.$resparent[0]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price;
					};
					
					$comboTabs .= '</div>
					</div>
					<div class="col-md-1"><div class="position-icon text-center"><i class="mdi mdi-plus prod-plus"></i></div></div>
					<div class="col-md-3">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img2[0].'" alt="'.$results[0]->product_name.'" class="img-fluid">
					<div class="combname">'.$results[0]->product_name.'</div>
					<div class="combprices">'; 
					
					if($results[0]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$results[0]->sale_price.'</span>';
						 $comboTabs .= ' <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$results[0]->product_price.'</span>';
						 $comboTabs .= ' <span class="discounts">(Save '.$results[0]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$results[0]->product_price;
					};
					
					if($resparent[0]->sale_price > 0){
						$prodPrice0 = $resparent[0]->sale_price;
					}else{
						$prodPrice0 = $resparent[0]->product_price;
					};
					
					if($results[0]->sale_price > 0){
						$prodPrice1 = $results[0]->sale_price;
					}else{
						$prodPrice1 = $results[0]->product_price;
					};				
					
					$comboOriginal = ($resparent[0]->product_price + $results[0]->product_price);
					$comboTotals = ($prodPrice0 + $prodPrice1);
					$comboDiscounts = ( (int)$resparent[0]->discounts +  (int)$results[0]->discounts );
					$discountNumber = ($comboOriginal - $comboTotals);
					
					$comboTabs .= '</div>				
					</div>
					<div class="col-md-1 text-center"><div class="position-icon text-center"><i class="mdi mdi-equal prod-equal"></i></div></div>
					<div class="col-md-4">
					<div class="comboTotals">Combo Total Price</div>
					<div class="final-prices">
					<span class="text-dark"> <strong><i class="mdi mdi-currency-inr"></i>'.$comboTotals.'</strong> </span> <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$comboOriginal.'</span>
					</div>
					<div class="py-1">
					<span class="sale-prices">( '.$comboDiscounts.'% OFF)</span> <span class="total-discount">Discount <i class="mdi mdi-currency-inr"></i> '.$discountNumber.'</span>
					
					<div class="btnaddtobag py-2">
					<button class="btn btn-sm btn-by-now" onclick="addto_cartcombo('.$resparent[0]->pid.','.$results[0]->pid.');">Add to bag <i class="mdi mdi-basket"></i></button>
					</div>
					<div class=""><strong>Combo Return Window: <i class="mdi mdi-twitter-retweet"></i></strong> No Returns Accepted for this product</div> 
					</div>
					</div>
					';				
				
				};
				
				
				// combo 2
				if($s == 2){
				
					$img1 = explode(',', rtrim($resparent[0]->product_images,','));
					$img2 = explode(',', rtrim($results[1]->product_images,','));
					$comboTabs .= '
					<div class="col-md-3">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img1[0].'" alt="'.$resparent[0]->product_name.'" class="img-fluid">
					<div class="combname">'.$resparent[0]->product_name.'</div>
					<div class="combprices">'; 
					
					if($resparent[0]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$resparent[0]->sale_price.'</span>';
						 $comboTabs .= '<span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price.'</span>';
						 $comboTabs .= '<span class="discounts">(Save '.$resparent[0]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price;
					};
					
					$comboTabs .= '</div>
					</div>
					<div class="col-md-1"><div class="position-icon text-center"><i class="mdi mdi-plus prod-plus"></i></div></div>
					<div class="col-md-3">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img2[0].'" alt="'.$results[1]->product_name.'" class="img-fluid">
					<div class="combname">'.$results[1]->product_name.'</div>
					<div class="combprices">'; 
					
					if($results[1]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$results[1]->sale_price.'</span>';
						 $comboTabs .= ' <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$results[1]->product_price.'</span>';
						 $comboTabs .= ' <span class="discounts">(Save '.$results[1]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$results[1]->product_price;
					};
					
					if($resparent[0]->sale_price > 0){
						$prodPrice0 = $resparent[0]->sale_price;
					}else{
						$prodPrice0 = $resparent[0]->product_price;
					};
					
					if($results[1]->sale_price > 0){
						$prodPrice1 = $results[1]->sale_price;
					}else{
						$prodPrice1 = $results[1]->product_price;
					};				
					
					$comboOriginal = ($resparent[0]->product_price + $results[1]->product_price);
					$comboTotals = ($prodPrice0 + $prodPrice1);
					$comboDiscounts = ( (int)$resparent[0]->discounts +  (int)$results[1]->discounts );
					$discountNumber = ($comboOriginal - $comboTotals);
					
					$comboTabs .= '</div>				
					</div>
					<div class="col-md-1 text-center"><div class="position-icon text-center"><i class="mdi mdi-equal prod-equal"></i></div></div>
					<div class="col-md-4">
					<div class="comboTotals">Combo Total Price</div>
					<div class="final-prices">
					<span class="text-dark"> <strong><i class="mdi mdi-currency-inr"></i>'.$comboTotals.'</strong> </span> <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$comboOriginal.'</span>
					</div>
					<div class="py-1">
					<span class="sale-prices">( '.$comboDiscounts.'% OFF)</span> <span class="total-discount">Discount <i class="mdi mdi-currency-inr"></i> '.$discountNumber.'</span>
					
					<div class="btnaddtobag py-2">
					<button class="btn btn-sm btn-by-now" onclick="addto_cartcombo('.$resparent[0]->pid.','.$results[1]->pid.');">Add to bag <i class="mdi mdi-basket"></i></button>
					</div>
					<div class=""><strong>Combo Return Window: <i class="mdi mdi-twitter-retweet"></i></strong> No Returns Accepted for this product</div> 
					</div>
					</div>
					';				
				
				};
				
				
				// combo 3
				if($s == 3){
					
					$img1 = explode(',', rtrim($resparent[0]->product_images,','));
					$img2 = explode(',', rtrim($results[2]->product_images,','));
					$comboTabs .= '
					<div class="col-md-3">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img1[0].'" alt="'.$resparent[0]->product_name.'" class="img-fluid">
					<div class="combname">'.$resparent[0]->product_name.'</div>
					<div class="combprices">'; 
					
					if($resparent[0]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$resparent[0]->sale_price.'</span>';
						 $comboTabs .= '<span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price.'</span>';
						 $comboTabs .= '<span class="discounts">(Save '.$resparent[0]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price;
					};
					
					$comboTabs .= '</div>
					</div>
					<div class="col-md-1"><div class="position-icon text-center"><i class="mdi mdi-plus prod-plus"></i></div></div>
					<div class="col-md-3">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img2[0].'" alt="'.$results[2]->product_name.'" class="img-fluid">
					<div class="combname">'.$results[2]->product_name.'</div>
					<div class="combprices">'; 
					
					if($results[2]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$results[2]->sale_price.'</span>';
						 $comboTabs .= ' <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$results[2]->product_price.'</span>';
						 $comboTabs .= ' <span class="discounts">(Save '.$results[2]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$results[2]->product_price;
					};
					
					if($resparent[0]->sale_price > 0){
						$prodPrice0 = $resparent[0]->sale_price;
					}else{
						$prodPrice0 = $resparent[0]->product_price;
					};
					
					if($results[2]->sale_price > 0){
						$prodPrice1 = $results[2]->sale_price;
					}else{
						$prodPrice1 = $results[2]->product_price;
					};				
					
					$comboOriginal = ($resparent[0]->product_price + $results[2]->product_price);
					$comboTotals = ($prodPrice0 + $prodPrice1);
					$comboDiscounts = ( (int)$resparent[0]->discounts +  (int)$results[2]->discounts );
					$discountNumber = ($comboOriginal - $comboTotals);
					
					$comboTabs .= '</div>				
					</div>
					<div class="col-md-1 text-center"><div class="position-icon text-center"><i class="mdi mdi-equal prod-equal"></i></div></div>
					<div class="col-md-4">
					<div class="comboTotals">Combo Total Price</div>
					<div class="final-prices">
					<span class="text-dark"> <strong><i class="mdi mdi-currency-inr"></i>'.$comboTotals.'</strong> </span> <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$comboOriginal.'</span>
					</div>
					<div class="py-1">
					<span class="sale-prices">( '.$comboDiscounts.'% OFF)</span> <span class="total-discount">Discount <i class="mdi mdi-currency-inr"></i> '.$discountNumber.'</span>
					
					<div class="btnaddtobag py-2">
					<button class="btn btn-sm btn-by-now" onclick="addto_cartcombo('.$resparent[0]->pid.','.$results[2]->pid.');">Add to bag <i class="mdi mdi-basket"></i></button>
					</div>
					<div class=""><strong>Combo Return Window: <i class="mdi mdi-twitter-retweet"></i></strong> No Returns Accepted for this product</div> 
					</div>
					</div>
					';
					
				};
				
				
				// combo 4
				if($s == 4){
					
					$img1 = explode(',', rtrim($resparent[0]->product_images,','));
					$img2 = explode(',', rtrim($results[3]->product_images,','));
					$comboTabs .= '
					<div class="col-md-3">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img1[0].'" alt="'.$resparent[0]->product_name.'" class="img-fluid">
					<div class="combname">'.$resparent[0]->product_name.'</div>
					<div class="combprices">'; 
					
					if($resparent[0]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$resparent[0]->sale_price.'</span>';
						 $comboTabs .= '<span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price.'</span>';
						 $comboTabs .= '<span class="discounts">(Save '.$resparent[0]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$resparent[0]->product_price;
					};
					
					$comboTabs .= '</div>
					</div>
					<div class="col-md-1"><div class="position-icon text-center"><i class="mdi mdi-plus prod-plus"></i></div></div>
					<div class="col-md-3">
					<img src="'.base_url().'/uploads/products/thumbnails/'.$img2[0].'" alt="'.$results[3]->product_name.'" class="img-fluid">
					<div class="combname">'.$results[3]->product_name.'</div>
					<div class="combprices">'; 
					
					if($results[3]->sale_price > 0){
						 $comboTabs .= '<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$results[3]->sale_price.'</span>';
						 $comboTabs .= ' <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$results[3]->product_price.'</span>';
						 $comboTabs .= ' <span class="discounts">(Save '.$results[3]->discounts.'%)</span>';
					}else{
						 $comboTabs .= '<i class="mdi mdi-currency-inr"></i>'.$results[3]->product_price;
					};
					
					if($resparent[0]->sale_price > 0){
						$prodPrice0 = $resparent[0]->sale_price;
					}else{
						$prodPrice0 = $resparent[0]->product_price;
					};
					
					if($results[3]->sale_price > 0){
						$prodPrice1 = $results[3]->sale_price;
					}else{
						$prodPrice1 = $results[3]->product_price;
					};				
					
					$comboOriginal = ($resparent[0]->product_price + $results[3]->product_price);
					$comboTotals = ($prodPrice0 + $prodPrice1);
					$comboDiscounts = ( (int)$resparent[0]->discounts +  (int)$results[3]->discounts );
					$discountNumber = ($comboOriginal - $comboTotals);
					
					$comboTabs .= '</div>				
					</div>
					<div class="col-md-1 text-center"><div class="position-icon text-center"><i class="mdi mdi-equal prod-equal"></i></div></div>
					<div class="col-md-4">
					<div class="comboTotals">Combo Total Price</div>
					<div class="final-prices">
					<span class="text-dark"> <strong><i class="mdi mdi-currency-inr"></i>'.$comboTotals.'</strong> </span> <span class="mrp-prices"> <i class="mdi mdi-currency-inr"></i>'.$comboOriginal.'</span>
					</div>
					<div class="py-1">
					<span class="sale-prices">( '.$comboDiscounts.'% OFF)</span> <span class="total-discount">Discount <i class="mdi mdi-currency-inr"></i> '.$discountNumber.'</span>
					
					<div class="btnaddtobag py-2">
					<button class="btn btn-sm btn-by-now" onclick="addto_cartcombo('.$resparent[0]->pid.','.$results[3]->pid.');">Add to bag <i class="mdi mdi-basket"></i></button>
					</div>
					<div class=""><strong>Combo Return Window: <i class="mdi mdi-twitter-retweet"></i></strong> No Returns Accepted for this product</div> 
					</div>
					</div>
					';
					
				};				
				
			  // end combos
			  
			  $comboTabs .= '</div></div>';
		  
		  $s++;
		  }
		  
		  $comboTabs .= '</div></div>';
		  
		 };	
		
		
		// check if already in wishlist		
		$currVal = unserialize(get_cookie('wishList'));
		$pid = $product['pid'];
		if(!empty($currVal)){
			if(in_array($pid, $currVal)){				
				$isShortlist = 1;				
			}else{
				$isShortlist = 2;
			};
		}else{
			$isShortlist = 2;
		}
		
		$data = [ 
			 'menus_left' => $menuModel->mainMenusLeft(),
			 'menus_right' => $menuModel->mainMenusRight(),
			 'pages' => $productMeta,
			 'parent_category' => $parent_category,
			 'secondary_category' => $secondary_category,
			 'product' => $product,
			 'relatedProducts' => $relatedProducts,
			 'boutProducts' => $boutProducts,
			 'comboTabs' => $comboTabs,
			 'isShortlist' => $isShortlist,
			 'reviews' => $reviews
		];		
		
		// desktop view
		if( device() == 1){ 
		
		echo view('web/includes/header',$data);
		echo view('web/single_product',$data);
		echo view('web/includes/footer');
		}
		else{
		    echo view('web/includes/responsive_header',$data);
			echo view('web/single_product',$data);
			echo view('web/includes/responsive_footer');
		}
		
	}
	
	
}
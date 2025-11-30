<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\PagesModel;
use App\Models\BannerModel;
use App\Models\UserShippingAddressModel;
use App\Models\ChildDetailModel;
use App\Models\MenuModel;
use App\Models\HomepageModel;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\WishListModel;
use App\Models\ReturnedModel;
use CodeIgniter\Database\ConnectionInterface;


require_once FCPATH . 'public/dompdf/autoload.inc.php';

class Home extends BaseController
{	

	public function index()
    {
      

		$pagesModel = new PagesModel();
		$homepageModel = new HomepageModel();
		$bannerModel = new BannerModel();
		$menuModel = new MenuModel();
		$productModel = new ProductModel();
		$categoryModel = new CategoryModel();
		
		helper('devices_helper');
		helper('cookie', 'url');		

		// desktop view
		if( device() == 1){ 			
					
			$bnrs = $homepageModel->where('id',1)->first();
			$sec_one = $homepageModel->where('id',2)->first();
			$sec_two = $homepageModel->where('id',4)->first();
			$sec_four = $homepageModel->where('id',5)->first();
			$sec_five = $homepageModel->where('id',6)->first();			
			$sec_seven = $homepageModel->where('id',8)->first();
			$sec_seven_two = $homepageModel->where('id',21)->first();
			$sec_eight = $homepageModel->where('id',9)->first();
			$sec_authors = $homepageModel->where('id',10)->first();
			$sec_ten = $homepageModel->where('id',11)->first();
			$sec_eleven = $homepageModel->where('id',12)->first();
			$sec_twelve = $homepageModel->where('id',13)->first();
			$sec_thirteen = $homepageModel->where('id',14)->first();
			$sec_forteen = $homepageModel->where('id',15)->first();
			$sec_fifteen = $homepageModel->where('id',16)->first();
			$sec_sixteen = $homepageModel->where('id',17)->first();
			$sec_seventeen = $homepageModel->where('id',18)->first();
			$sec_eigthteen = $homepageModel->where('id',19)->first();
			$frmNinteen = $homepageModel->where('id',20)->first();
			
			$db = \Config\Database::connect();					
			$records = $homepageModel->where('id',6)->first();
			$contents = json_decode($records['block_content'],true);
			$mybrands = $contents[0]['shopby_brand'];
			 
			if(!empty($mybrands)){				 
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand WHERE FIND_IN_SET(brandid,'$mybrands')");
			  $results = $query->getResult();
			  $shopbybrands = '';
			  foreach($results as $thumbs):					  
				 $shopbybrands .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brands/'.$thumbs->brand_thumb.'"></a></li>';						 
			  endforeach;
				
			}else{
			  
			  $shopbybrands = '';
			  
			};
			
			// brand stores
			$records = $homepageModel->where('id',11)->first();
			$contents = json_decode($records['block_content'],true);
			$brandtStores = $contents[0]['brandtStores'];
			 
			if(!empty($brandtStores)){				 
			  $brandstore = '';
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand_store WHERE FIND_IN_SET(brandid,'$brandtStores') LIMIT 8");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):					  
				 $brandstore .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brand-stores/'.$thumbs->brand_thumb.'"></a></li>';					 
			  endforeach;
				
			}else{
			  
			  $brandstore = '';
			  
			}
			
			//homepage products
			$brpro = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,18' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
			   
			   
			  
			  foreach($results as $thumbs):
			     $brpro .= '<div class="category">
					<a href='.base_url().'/products/action-games-and-toys>
					<div class="in-category">Toys & Games</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro .='<a href='.base_url().'/products/toys-and-games/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro .= '</div>';
			  
			  			//homepage products 2
			$brpro2 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,24' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
			   
			   
			  
			  foreach($results as $thumbs):
			     $brpro2 .= '<div class="category">
					<a href='.base_url().'/products/construction-and-building-toys/>
					<div class="in-category">Construction & Building Toys</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro2  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro2  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro2 .='<a href='.base_url().'/products/construction-and-building-toys/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro2 .= '</div>';
			
			
			//homepage products 3
			$brpro3 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '17,56' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro3 .= '<div class="category">
					<a href='.base_url().'/products/laptops-and-printers/>
					<div class="in-category">Gadgets</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro3  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro3  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro3 .='<a href='.base_url().'/products/gadgets/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro3 .= '</div>';
			  
			  
			  //homepage products 4
			$brpro4 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '2,35' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro4 .= '<div class="category">
					<a href='.base_url().'/products/outdoor-sports/>
					<div class="in-category">Sports & Outdoor</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro4  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro4  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro4 .='<a href='.base_url().'/products/sports-and-outdoor/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro4 .= '</div>';
			  
			  
			  			//homepage products 5
			$brpro5 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '103,105' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro5 .= '<div class="category">
					<a href='.base_url().'/products/mother-and-baby-books/>
					<div class="in-category">Books</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro5  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro5  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro5 .='<a href='.base_url().'/products/books/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro5 .= '</div>';
			  
			  
			  			//homepage products 6
			$brpro6 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,23' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro6 .= '<div class="category">
					<a href='.base_url().'/products/activity-kits-and-toys/>
					<div class="in-category">Activity Kits & Toys</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro6  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro6  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro6 .='<a href='.base_url().'/products/activity-kits-and-toys/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro6 .= '</div>';
			  
			  
			  			//homepage products 7
			$brpro7 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '5,39' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro7 .= '<div class="category">
					<a href='.base_url().'/products/ride-ons-and-cycles/>
					<div class="in-category">Ride-Ons & Cycles</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro7  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro7  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro7 .='<a href='.base_url().'/products/ride-ons-and-cycles/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro7 .= '</div>';
			  
			  
			  			//homepage products 8
			$brpro8 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '6,43' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro8 .= '<div class="category">
					<a href='.base_url().'/products/baby-gear-and-utility/>
					<div class="in-category">Baby Gear & Utility</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro8  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro8  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro8 .='<a href='.base_url().'/products/baby-gear-and-utility/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro8 .= '</div>';
			  
			  
			  			//homepage products 9
			$brpro9 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '7,46' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro9 .= '<div class="category">
					<a href='.base_url().'/products/school-and-travel/>
					<div class="in-category">School & Travel</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
						
						if($thumbs->sale_price > 0){
			$brpro9  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $brpro9  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
						$brpro9 .='<a href='.base_url().'/products/school-and-travel/'.$thumbs->product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro9 .= '</div>';
			  
			  
			 //Infant's Corner products
			$infant = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,31' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$infant .= '<div class="col-md-3 col-6 text-center mb-3">
			<a href='.base_url().'/products/soft-toys/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,100).'...</div>
			
            <div class="prod-prices">
			<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>
			</a>
			</div>';
			endforeach;
			  
			$infant .= '</div>';


			 //Activity Corner products
			$activity = '<div class="maindiv product-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,23' ORDER BY date_created DESC LIMIT 12;");
			  $results = $query->getResult();
			   			  
			  foreach($results as $thumbs):
			     $activity  .= '<div class="col-md-3 col-6 mb-5 text-center">
			<a href='.base_url().'/products/activity-kits-and-toys/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="outwear_edit">
			<div class="outwear_edit_name">'.substr($thumbs->product_name,0,15).'...</br>';
			
if($thumbs->sale_price > 0){
	
 $activity  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span><span class="r2 R12_42 text-secondary px-1"><del><i class="mdi mdi-currency-inr"></i> '.$thumbs->product_price.'</del></span>';
  
}else{
	
  $activity  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span>';
   
}
		$activity  .= '	</div>
			
			</a>
			</div>';
			  endforeach;
			  
			  $activity  .= '</div>';


			//Accessories
			$acc = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '17,57' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$acc .= '<div class="col-md-3 col-6 text-center mb-3">
			<a href='.base_url().'/products/accessories/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,100).'...</div>
            <div class="prod-prices">
			<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>
			</a>
			</div>';
			endforeach;
			  
			$acc .= '</div>';

            //Dollsets
			$doll = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,25' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$doll .= '<div class="col-md-3 col-6 text-center mb-3">
			<a href='.base_url().'/products/dolls-and-playsets/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,100).'...</div>
			<div class="prod-prices">
			<span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>
			</a>
			</div>';
			endforeach;
			  
			$doll .= '</div>';


            //Construction Toys
			$cons = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,24' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$cons .= '<div class="col-md-3 col-6 text-center mb-3">
			<a href='.base_url().'/products/construction-and-building-toys/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,100).'...</br></div>';
			if($thumbs->sale_price > 0){
			$cons  .= '<div class="prod-prices"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $cons  .= '<div class="prod-prices"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
	
		$cons  .= '</a>
			</div>';
			endforeach;
			  
			$cons .= '</div>';

            //Playstructure Toys
			$play = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '2,38' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$play .= '<div class="col-md-3 col-6 text-center mb-3">
			<a href='.base_url().'/products/play-structures/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,100).'...</br></div>';
			if($thumbs->sale_price > 0){
			$play  .= '<div class="prod-prices"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $play  .= '<div class="prod-prices"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
	
		   $play  .= '</a>
			</div>';
			endforeach;
			  
			$play .= '</div>';


            //baby utility
			$util= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '6,43' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$util .= '<div class="col-md-3 text-center mb-3">
			<a href='.base_url().'/products/baby-utility/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,100).'...</br></div>';
			if($thumbs->sale_price > 0){
			$util  .= '<div class="prod-prices"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $util  .= '<div class="prod-prices"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
	
		    $util  .= '</a>
			</div>';
			endforeach;
			  
			$util .= '</div>';


            //Story books
			$story= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '103,105' ORDER BY date_created DESC LIMIT 18;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$story .= '<div class="col-md-2 text-center mb-3">
			<a href='.base_url().'/products/story-books/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-square">
			<div class="prodname">'.substr($thumbs->product_name,0,15).'...</br>';
			if($thumbs->sale_price > 0){
	
 $story  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span><span class="r2 R12_42 text-secondary px-1"><del><i class="mdi mdi-currency-inr"></i> '.$thumbs->product_price.'</del></span>';
  
}else{
	
  $story  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span>';
   
}
		$story  .= '	</div>
			</a>
			</div>';
			endforeach;
			  
			$story .= '</div>';

            //bags
			$bag= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '7,45' ORDER BY date_created DESC LIMIT 6;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$bag .= '<div class="col-md-4 text-center mb-3">
			<a href='.base_url().'/products/school-supplies/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-square">
			<div class="prodname">'.substr($thumbs->product_name,0,15).'...</br>';
			if($thumbs->sale_price > 0){
	
 $bag  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span><span class="r2 R12_42 text-secondary px-1"><del><i class="mdi mdi-currency-inr"></i> '.$thumbs->product_price.'</del></span>';
  
}else{
	
  $bag  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span>';
   
}
		$bag  .= '	</div>
			</a>
			</div>';
			endforeach;
			  
			$bag .= '</div>';


            //Baby Gear
			$gear= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '6,43' ORDER BY date_created DESC LIMIT 6;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$gear .= '<div class="col-md-4 text-center mb-3">
			<a href='.base_url().'/products/baby-gear/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-square">
			<div class="prodname">'.substr($thumbs->product_name,0,15).'...</br>';
			if($thumbs->sale_price > 0){
	
 $gear  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span><span class="r2 R12_42 text-secondary px-1"><del><i class="mdi mdi-currency-inr"></i> '.$thumbs->product_price.'</del></span>';
  
}else{
	
  $gear  .= '<span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span>';
   
}
		$gear  .= '	</div>
			</a>
			</div>';
			endforeach;
			  
			$gear .= '</div>';

			 //Rideon
			$ride = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '5,39' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$ride .= '<div class="col-md-3 text-center mb-3">
			<a href='.base_url().'/products/ride-ons/'.$thumbs->cus_product_slug.'>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,100).'...</br></div>';
			if($thumbs->sale_price > 0){
			$ride  .= '<div class="prod-prices"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
			</div>';
			}else{
	         $ride  .= '<div class="prod-prices"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
			</div>';
			}
	
		    $ride  .= '</a>
			</div>';
			endforeach;
			  
			$ride .= '</div>';



			  
			// gadgetstore
			$records = $homepageModel->where('id',15)->first();
			$contents = json_decode($records['block_content'],true);
			$gadgetStore = $contents[0]['gadgetStore'];
			 
			if(!empty($gadgetStore)){				 
			  $gadgetstore = '';
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand_store WHERE FIND_IN_SET(brandid,'$gadgetStore')");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):					  
				 $gadgetstore .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brand-stores/'.$thumbs->brand_thumb.'"></a></li>';	
			  endforeach;
				
			}else{
			  
			  $gadgetstore = '';
			  
			}
			
			// sportstore
			$records = $homepageModel->where('id',14)->first();
			$contents = json_decode($records['block_content'],true);
			$sportStores = $contents[0]['sportStores'];
			 
			if(!empty($sportStores)){				 
			  $sportstore = '';
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand_store WHERE FIND_IN_SET(brandid,'$sportStores')");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):					  
				 $sportstore .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brand-stores/'.$thumbs->brand_thumb.'"></a></li>';						 
			  endforeach;
				
			}else{
			  
			  $sportstore = '';
			  
			}
						
			
			// create boutiques
			$boutiqueItems = '';
			$boutiqueItems .= '<div class="category-list">';			
			$boutiques = json_decode( $sec_one['block_content'],true );
			$i = 0;
			foreach($boutiques as $rows):
			$i++;
			if($i > 1){
			    
				// get item details
			   $rowId = $rows['rowCategory'];
			   $blockFirst = $homepageModel->where('block_title', $rowId.'rowItem1')->first();
			   $blk1 = json_decode( $blockFirst['block_content'],true );
			   
			   $blockSecond = $homepageModel->where('block_title', $rowId.'rowItem2')->first();
			   $blk2 = json_decode( $blockSecond['block_content'],true );
			   
			   $blockThird = $homepageModel->where('block_title', $rowId.'rowItem3')->first();
			   $blk3 = json_decode( $blockThird['block_content'],true );					
				
							   
				//$boutiqueItems .= '<div class="category-list">';
				
				$boutiqueItems .= '<div class="category">
					<a href="'.$blk1[0]['btnUrl'].'">
					<div class="in-category">'.$blk1[0]['catText'].'</div>
					<img src="'.base_url().'/uploads/home/'.$blk1[0]['itemFile'].'" alt="'.$blk1[0]['item_title'].'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$blk1[0]['item_title'].'</div>
						<div class="cat-keyword text-truncate">'.$blk1[0]['item_subtitle'].'</div>
						<div class="link-shop-now"><a href="'.$blk1[0]['btnUrl'].'" class="btn-shop-now">'.$blk1[0]['btnTxt'].'</a></div>
					</div>
				</div>';
				
				
				$boutiqueItems .= '<div class="category">
					<a href="'.$blk2[0]['btnUrl'].'">
					<div class="in-category">'.$blk2[0]['catText'].'</div>
					<img src="'.base_url().'/uploads/home/'.$blk2[0]['itemFile'].'" alt="'.$blk2[0]['item_title'].'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$blk2[0]['item_title'].'</div>
						<div class="cat-keyword text-truncate">'.$blk2[0]['item_subtitle'].'</div>
						<div class="link-shop-now"><a href="'.$blk2[0]['btnUrl'].'" class="btn-shop-now">'.$blk2[0]['btnTxt'].'</a></div>
					</div>
				</div>';
				
				
				$boutiqueItems .= '<div class="category">
					<a href="'.$blk3[0]['btnUrl'].'">
					<div class="in-category">'.$blk3[0]['catText'].'</div>
					<img src="'.base_url().'/uploads/home/'.$blk3[0]['itemFile'].'" alt="'.$blk3[0]['item_title'].'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$blk3[0]['item_title'].'</div>
						<div class="cat-keyword text-truncate">'.$blk3[0]['item_subtitle'].'</div>
						<div class="link-shop-now"><a href="'.$blk3[0]['btnUrl'].'" class="btn-shop-now">'.$blk3[0]['btnTxt'].'</a></div>
					</div>
				</div>';				
  
			//$boutiqueItems .= '</div>';
			   
			}
			endforeach;
			
			$boutiqueItems .= '</div>';	
			
			
			
			// you may also like list
		$getrelatedProds = $db->query("SELECT * FROM mft_product WHERE product_categories = '103,105' ORDER BY RAND()");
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
			<a href="'.base_url().'/products/mother-and-baby-books/'.$prod->cus_product_slug.'">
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
			
			
			$pages = $pagesModel->where('is_home', 1)->first();	
			$data = [ 
				'menus_left' => $menuModel->mainMenusLeft(),
				'menus_right' => $menuModel->mainMenusRight(),
				'parent_category' => $parent_category,
				'boutiqueItems' => $boutiqueItems,
				'brpro' => $brpro,
				'brpro2' => $brpro2,
				'brpro3' => $brpro3,
				'brpro4' => $brpro4,
				'brpro5' => $brpro5,
				'brpro6' => $brpro6,
				'brpro7' => $brpro7,
				'brpro8' => $brpro8,
				'brpro9' => $brpro9,
				'infant' => $infant,
				'activity' => $activity,
				'acc' => $acc,
                'doll' => $doll,
                'cons' => $cons,
                'play' => $play,
                'util' => $util,
                'story' => $story,
                'bag' => $bag,
                'gear' => $gear,
				'ride' => $ride,
 				'shopbybrands' => $shopbybrands,
				'brandstore' => $brandstore,
				'sportstore' => $sportstore,
				'gadgetstore' => $gadgetstore,
				'pages' => $pages,
				'bnrs' =>$bnrs,
				'sec_one' => $sec_one,
				'sec_two' => $sec_two,
				'sec_four' => $sec_four,
				'sec_five' => $sec_five,
				'sec_seven' => $sec_seven,
				'sec_seven_two' => $sec_seven_two,
				'sec_eight' => $sec_eight,
				'sec_authors' => $sec_authors,
				'sec_ten' => $sec_ten,
				'sec_eleven' => $sec_eleven,
				'sec_twelve' => $sec_twelve,
				'sec_thirteen' => $sec_thirteen,
				'sec_forteen' => $sec_forteen,
				'sec_fifteen' => $sec_fifteen,
				'sec_sixteen' => $sec_sixteen,
				'sec_seventeen' => $sec_seventeen,
				'sec_eigthteen' => $sec_eigthteen,
				'frmNinteen' => $frmNinteen,
				'product' => $product,
			    'relatedProducts' => $relatedProducts,
			    'boutProducts' => $boutProducts
		    ];			
			
			echo view('web/includes/header',$data);
			echo view('web/home',$data);
			echo view('web/includes/footer');
			
			
		
		}else{
			
			
			
			// mobile view
		//	$data['pages'] = $pagesModel->where('is_home', 1)->first();
			
			$bnrs = $homepageModel->where('id',1)->first();
			$sec_one = $homepageModel->where('id',2)->first();
			$sec_two = $homepageModel->where('id',4)->first();
			$sec_four = $homepageModel->where('id',5)->first();
			$sec_five = $homepageModel->where('id',6)->first();			
			$sec_seven = $homepageModel->where('id',8)->first();
			$sec_seven_two = $homepageModel->where('id',21)->first();
			$sec_eight = $homepageModel->where('id',9)->first();
			$sec_authors = $homepageModel->where('id',10)->first();
			$sec_ten = $homepageModel->where('id',11)->first();
			$sec_eleven = $homepageModel->where('id',12)->first();
			$sec_twelve = $homepageModel->where('id',13)->first();
			$sec_thirteen = $homepageModel->where('id',14)->first();
			$sec_forteen = $homepageModel->where('id',15)->first();
			$sec_fifteen = $homepageModel->where('id',16)->first();
			$sec_sixteen = $homepageModel->where('id',17)->first();
			$sec_seventeen = $homepageModel->where('id',18)->first();
			$sec_eigthteen = $homepageModel->where('id',19)->first();
			$frmNinteen = $homepageModel->where('id',20)->first();
			
			$db = \Config\Database::connect();					
			$records = $homepageModel->where('id',6)->first();
			$contents = json_decode($records['block_content'],true);
			$mybrands = $contents[0]['shopby_brand'];
			 
			if(!empty($mybrands)){				 
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand WHERE FIND_IN_SET(brandid,'$mybrands')");
			  $results = $query->getResult();
			  $shopbybrands = '';
			  foreach($results as $thumbs):					  
				 $shopbybrands .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brands/'.$thumbs->brand_thumb.'"></a></li>';						 
			  endforeach;
				
			}else{
			  
			  $shopbybrands = '';
			  
			};
			
			// brand stores
			$records = $homepageModel->where('id',11)->first();
			$contents = json_decode($records['block_content'],true);
			$brandtStores = $contents[0]['brandtStores'];
			 
			if(!empty($brandtStores)){				 
			  $brandstore = '';
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand_store WHERE FIND_IN_SET(brandid,'$brandtStores') LIMIT 8");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):					  
				 $brandstore .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brand-stores/'.$thumbs->brand_thumb.'"></a></li>';					 
			  endforeach;
				
			}else{
			  
			  $brandstore = '';
			  
			}
			
			//homepage products
			$brpro = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,18' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
			   
			   
			  
			  foreach($results as $thumbs):
			     $brpro .= '<div class="category">
					<a href='.base_url().'/products/action-games-and-toys>
					<div class="in-category">Toys & Games</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/toys-and-games/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro .= '</div>';
			  
			  			//homepage products 2
			$brpro2 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,24' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
			   
			   
			  
			  foreach($results as $thumbs):
			     $brpro2 .= '<div class="category">
					<a href='.base_url().'/products/construction-and-building-toys/>
					<div class="in-category">Construction & Building Toys</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/construction-and-building-toys/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro2 .= '</div>';
			
			
			//homepage products 3
			$brpro3 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '17,56' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro3 .= '<div class="category">
					<a href='.base_url().'/products/laptops-and-printers/>
					<div class="in-category">Gadgets</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/gadgets/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro3 .= '</div>';
			  
			  
			  //homepage products 4
			$brpro4 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '2,35' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro4 .= '<div class="category">
					<a href='.base_url().'/products/outdoor-sports/>
					<div class="in-category">Sports & Outdoor</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/sports-and-outdoor/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro4 .= '</div>';
			  
			  
			  			//homepage products 5
			$brpro5 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '103,105' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro5 .= '<div class="category">
					<a href='.base_url().'/products/mother-and-baby-books/>
					<div class="in-category">Books</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/books/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro5 .= '</div>';
			  
			  
			  			//homepage products 6
			$brpro6 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,23' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro6 .= '<div class="category">
					<a href='.base_url().'/products/activity-kits-and-toys/>
					<div class="in-category">Activity Kits & Toys</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/activity-kits-and-toys/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro6 .= '</div>';
			  
			  
			  			//homepage products 7
			$brpro7 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '5,39' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro7 .= '<div class="category">
					<a href='.base_url().'/products/ride-ons-and-cycles/>
					<div class="in-category">Ride-Ons & Cycles</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/ride-ons-and-cycles/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro7 .= '</div>';
			  
			  
			  			//homepage products 8
			$brpro8 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '6,43' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro8 .= '<div class="category">
					<a href='.base_url().'/products/baby-gear-and-utility/>
					<div class="in-category">Baby Gear & Utility</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/baby-gear-and-utility/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro8 .= '</div>';
			  
			  
			  			//homepage products 9
			$brpro9 = '<div class="category-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '7,46' ORDER BY RAND() LIMIT 1;");
			  $results = $query->getResult();
		  
			  foreach($results as $thumbs):
			     $brpro9 .= '<div class="category">
					<a href='.base_url().'/products/school-and-travel/>
					<div class="in-category">School & Travel</div>
					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>
						<div class="cat-keyword text-truncate">'.$thumbs->meta_description.'</div>
						<a href='.base_url().'/products/school-and-travel/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $brpro9 .= '</div>';
			  
			  
			 //Infant's Corner products
			$infant = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,31' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$infant .= '<div class="col-md-4 col-6 text-center mb-3">
			<a href='.base_url().'/products/soft-toys/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname cc">'.substr($thumbs->product_name,0,15).'...</div>
			<div class="prices">
              <span class="B14_42"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span><span class="r2 R12_42 text-secondary px-1"><del><i class="mdi mdi-currency-inr"></i> '.$thumbs->product_price.'</del></span>
            </div>
			</a>
			</div>';
			endforeach;
			  
			$infant .= '</div>';


			 //Activity Corner products
			$activity = '<div class="maindiv product-list">';
			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,23' ORDER BY date_created DESC LIMIT 12;");
			  $results = $query->getResult();
			   			  
			  foreach($results as $thumbs):
			     $activity  .= '<div class="col-md-2 col-6 mb-5 text-center">
			<a href='.base_url().'/products/activity-kits-and-toys>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="outwear_edit">
			<div class="outwear_edit_name">'.substr($thumbs->product_name,0,30).'</div>
			</a>
			</div>';
			  endforeach;
			  
			  $activity  .= '</div>';


			//Accessories
			$acc = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '17,57' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$acc .= '<div class="col-md-2 col-6 text-center mb-3">
			<a href='.base_url().'/products/accessories/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$acc .= '</div>';

            //Dollsets
			$doll = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,25' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$doll .= '<div class="col-md-2 col-6 text-center mb-3">
			<a href='.base_url().'/products/dolls-and-playsets/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$doll .= '</div>';


            //Construction Toys
			$cons = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '1,24' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$cons .= '<div class="col-md-2 col-6 text-center mb-3">
			<a href='.base_url().'/products/construction-and-building-toys/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$cons .= '</div>';

            //Playstructure Toys
			$play = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '2,38' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$play .= '<div class="col-md-2 col-6 text-center mb-3">
			<a href='.base_url().'/products/play-structures/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$play .= '</div>';


            //baby utility
			$util= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '6,43' ORDER BY date_created DESC LIMIT 12;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$util .= '<div class="col-md-2 col-6 text-center mb-3">
			<a href='.base_url().'/products/baby-utility/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$util .= '</div>';


            //Story books
			$story= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '103,105' ORDER BY date_created DESC LIMIT 18;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$story .= '<div class="col-md-2 col-6 text-center mb-3">
			<a href='.base_url().'/products/story-books/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-square">
			<div class="prodname">'.substr($thumbs->product_name,0,20).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$story .= '</div>';

            //bags
			$bag= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '7,45' ORDER BY date_created DESC LIMIT 6;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$bag .= '<div class="col-md-4 col-6 text-center mb-3">
			<a href='.base_url().'/products/school-supplies/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-square">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$bag .= '</div>';


            //Baby Gear
			$gear= '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '6,43' ORDER BY date_created DESC LIMIT 6;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$gear .= '<div class="col-md-4 col-6 text-center mb-3">
			<a href='.base_url().'/products/baby-gear/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-square">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$gear .= '</div>';

			 //Rideon
			$ride = '<div class="row product-list">';
			$query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE product_categories = '5,39' ORDER BY date_created DESC LIMIT 18;");
			$results = $query->getResult();
			   			  
			foreach($results as $thumbs):
			$ride .= '<div class="col-md-2 col-6 text-center mb-3">
			<a href='.base_url().'/products/ride-ons/>
			<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'" class="img-fluid round-images">
			<div class="prodname">'.substr($thumbs->product_name,0,35).'...</div>
			</a>
			</div>';
			endforeach;
			  
			$ride .= '</div>';



			  
			// gadgetstore
			$records = $homepageModel->where('id',15)->first();
			$contents = json_decode($records['block_content'],true);
			$gadgetStore = $contents[0]['gadgetStore'];
			 
			if(!empty($gadgetStore)){				 
			  $gadgetstore = '';
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand_store WHERE FIND_IN_SET(brandid,'$gadgetStore')");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):					  
				 $gadgetstore .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brand-stores/'.$thumbs->brand_thumb.'"></a></li>';	
			  endforeach;
				
			}else{
			  
			  $gadgetstore = '';
			  
			}
			
			// sportstore
			$records = $homepageModel->where('id',14)->first();
			$contents = json_decode($records['block_content'],true);
			$sportStores = $contents[0]['sportStores'];
			 
			if(!empty($sportStores)){				 
			  $sportstore = '';
			  $query   = $db->query("SELECT brand_thumb FROM mft_product_brand_store WHERE FIND_IN_SET(brandid,'$sportStores')");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):					  
				 $sportstore .= '<li class="brand-list"><a href="#"><img src="'.base_url().'/uploads/brand-stores/'.$thumbs->brand_thumb.'"></a></li>';						 
			  endforeach;
				
			}else{
			  
			  $sportstore = '';
			  
			}
						
			
			// create boutiques
			$boutiqueItems = '';
			$boutiqueItems .= '<div class="category-list">';			
			$boutiques = json_decode( $sec_one['block_content'],true );
			$i = 0;
			foreach($boutiques as $rows):
			$i++;
			if($i > 1){
			    
				// get item details
			   $rowId = $rows['rowCategory'];
			   $blockFirst = $homepageModel->where('block_title', $rowId.'rowItem1')->first();
			   $blk1 = json_decode( $blockFirst['block_content'],true );
			   
			   $blockSecond = $homepageModel->where('block_title', $rowId.'rowItem2')->first();
			   $blk2 = json_decode( $blockSecond['block_content'],true );
			   
			   $blockThird = $homepageModel->where('block_title', $rowId.'rowItem3')->first();
			   $blk3 = json_decode( $blockThird['block_content'],true );					
				
							   
				//$boutiqueItems .= '<div class="category-list">';
				
				$boutiqueItems .= '<div class="category">
					<a href="'.$blk1[0]['btnUrl'].'">
					<div class="in-category">'.$blk1[0]['catText'].'</div>
					<img src="'.base_url().'/uploads/home/'.$blk1[0]['itemFile'].'" alt="'.$blk1[0]['item_title'].'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$blk1[0]['item_title'].'</div>
						<div class="cat-keyword text-truncate">'.$blk1[0]['item_subtitle'].'</div>
						<div class="link-shop-now"><a href="'.$blk1[0]['btnUrl'].'" class="btn-shop-now">'.$blk1[0]['btnTxt'].'</a></div>
					</div>
				</div>';
				
				
				$boutiqueItems .= '<div class="category">
					<a href="'.$blk2[0]['btnUrl'].'">
					<div class="in-category">'.$blk2[0]['catText'].'</div>
					<img src="'.base_url().'/uploads/home/'.$blk2[0]['itemFile'].'" alt="'.$blk2[0]['item_title'].'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$blk2[0]['item_title'].'</div>
						<div class="cat-keyword text-truncate">'.$blk2[0]['item_subtitle'].'</div>
						<div class="link-shop-now"><a href="'.$blk2[0]['btnUrl'].'" class="btn-shop-now">'.$blk2[0]['btnTxt'].'</a></div>
					</div>
				</div>';
				
				
				$boutiqueItems .= '<div class="category">
					<a href="'.$blk3[0]['btnUrl'].'">
					<div class="in-category">'.$blk3[0]['catText'].'</div>
					<img src="'.base_url().'/uploads/home/'.$blk3[0]['itemFile'].'" alt="'.$blk3[0]['item_title'].'"></a>
					<div class="cat-description">
					    <span class="newtag">NEW ITEM</span>
						<div class="cat-title text-truncate">'.$blk3[0]['item_title'].'</div>
						<div class="cat-keyword text-truncate">'.$blk3[0]['item_subtitle'].'</div>
						<div class="link-shop-now"><a href="'.$blk3[0]['btnUrl'].'" class="btn-shop-now">'.$blk3[0]['btnTxt'].'</a></div>
					</div>
				</div>';				
  
			//$boutiqueItems .= '</div>';
			   
			}
			endforeach;
			
			$boutiqueItems .= '</div>';			
			
			$pages = $pagesModel->where('is_home', 1)->first();	
			$data = [ 
				'menus_left' => $menuModel->mainMenusLeft(),
				'menus_right' => $menuModel->mainMenusRight(),
				'parent_category' => $parent_category,
				'boutiqueItems' => $boutiqueItems,
				'brpro' => $brpro,
				'brpro2' => $brpro2,
				'brpro3' => $brpro3,
				'brpro4' => $brpro4,
				'brpro5' => $brpro5,
				'brpro6' => $brpro6,
				'brpro7' => $brpro7,
				'brpro8' => $brpro8,
				'brpro9' => $brpro9,
				'infant' => $infant,
				'activity' => $activity,
				'acc' => $acc,
                'doll' => $doll,
                'cons' => $cons,
                'play' => $play,
                'util' => $util,
                'story' => $story,
                'bag' => $bag,
                'gear' => $gear,
				'ride' => $ride,
 				'shopbybrands' => $shopbybrands,
				'brandstore' => $brandstore,
				'sportstore' => $sportstore,
				'gadgetstore' => $gadgetstore,
				'pages' => $pages,
				'bnrs' =>$bnrs,
				'sec_one' => $sec_one,
				'sec_two' => $sec_two,
				'sec_four' => $sec_four,
				'sec_five' => $sec_five,
				'sec_seven' => $sec_seven,
				'sec_seven_two' => $sec_seven_two,
				'sec_eight' => $sec_eight,
				'sec_authors' => $sec_authors,
				'sec_ten' => $sec_ten,
				'sec_eleven' => $sec_eleven,
				'sec_twelve' => $sec_twelve,
				'sec_thirteen' => $sec_thirteen,
				'sec_forteen' => $sec_forteen,
				'sec_fifteen' => $sec_fifteen,
				'sec_sixteen' => $sec_sixteen,
				'sec_seventeen' => $sec_seventeen,
				'sec_eigthteen' => $sec_eigthteen,
				'frmNinteen' => $frmNinteen
		    ];			
			
			
			
			
			echo view('web/includes/responsive_header',$data);
			echo view('web/home',$data);
			echo view('web/includes/responsive_footer');

			
		}

    }

public function achangepropic(){
$session = session();

$userModel = new UserModel();
// var_dump($_FILES['userpic']['tmp_name']);exit;
	 	$where = "userid = '".$session->get('userid')."'";
		$udata = $userModel->where($where)->first();
	$uidd =  $udata['user_id'];
 

		$user_id =  $session->get('user_int_id');
		$userid =  $session->get('user_id');
		$rand = rand(10000,99999);

	 move_uploaded_file($_FILES['userpic']['tmp_name'], 'uploads/users/customer/'.$userid.$rand.'.jpg');
	// echo $user_id;
	 //echo $userid;
	// echo ($_FILES['userpic']['tmp_name']);
//	exit();
	 
	 $userModel = new UserModel();
	 	$where = "user_id = '".$user_id."'";
		$udata = $userModel->where($where)->first();
		 
				 	$user_id = $udata['user_id'];
			 
					$update_data = [
					  'user_profile_pic' => $userid.$rand.".jpg",
					];
				//	exit();
					
					if($user_id != ''){
					$result = $userModel->update($user_id, $update_data);
					}else{
		    	$result = $userModel->update($uidd, $update_data);
					    
					}
					
					
		return redirect()->to(base_url().'/useraccount/profile');					
					
	 
//exit();
}
	
	public function useraccount($page){        
		
		$session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
	 
if($user_id == ''){
    
    
$userModel = new UserModel();
	 	$where = "userid = '".$session->get('user_id')."'";
		$udata = $userModel->where($where)->first();
	$user_id =  $udata['user_id'];
	$userid = $uidd;
	$session->set('user_id',$userid);
}



		$userModel = new UserModel();
		$userShippingAddressModel = new UserShippingAddressModel();
		$childModel = new ChildDetailModel();
		
		$where = "user_id = '".$user_id."'";
		$udata = $userModel->where($where)->first();
		$result = $childModel->where($where)->get();
	    $cdata = $result->getResult();
	   // var_dump($cdata);exit;
		$userShippingAddressData = $userShippingAddressModel->where($where)->first();
		 
		helper('devices_helper'); 
	 	helper('cookie', 'url');
		$menuModel = new MenuModel();
		$page_title = ucwords(str_replace('-', ' ', $page));
		$pages = [ 'page_title' => ucfirst($page_title), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
		
		$data = [
		  'menus_left' => $menuModel->mainMenusLeft(),
		  'menus_right' => $menuModel->mainMenusRight(), 
		  'page_title' => $page,
		  'pages' => $pages,
		  'udata' => $udata,
		  'cdata' => $cdata,
		  'userShippingAddressData' => $userShippingAddressData,
      'ses_prodata' => $ses_prodata
		  
		  
		];
		
    	if($page == 'order-history')
    	{
    	    
    	    $orderModel = new OrderModel();	
    	    $data['order_data'] = $orderModel->getOrdersByUser($user_id);
    	   // var_dump($data['order_data']);exit;
    	    	if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/order_history',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/order_history',$data);			
                echo view('web/includes/responsive_footer');
        		}
    	}elseif($page == 'manage-returns')
    	{
    	    
    	    $orderModel = new OrderModel();	
    	    $returnedModel = new ReturnedModel();	
    	    $orderIds = $returnedModel->select('order_id')->findAll();
    	    $orderIdsArray = array_column($orderIds, 'order_id');
    	    $data['order_id_for_return'] = $orderIdsArray;
    	    $data['order_data'] = $orderModel->getDeliver_Returned($user_id);
    	    	if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/manage_returns',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/manage_returns',$data);			
                echo view('web/includes/responsive_footer');
        		}
    	}elseif($page == 'quick-reorder')
    	{
    	    	$session = session();
	 	$user_id =  $session->get('user_id');
    	    $orderModel = new OrderModel();	
    	    $product_ids = $orderModel->where('user_id',$user_id)->select('product_id')->findAll();
    	    $product_ids = array_column($product_ids, 'product_id');
    	    
    	    
    	    if ($product_ids) {
                    $db = \Config\Database::connect();
                    
                
                
                    if (!empty($product_ids)) {
                        $product_ids_str = implode(',', $product_ids);
                       $db = \Config\Database::connect();	
                    	   $wishData = '<div class="category-list row">';
                			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE pid IN ($product_ids_str) ORDER BY RAND();");
                			  $results = $query->getResult();
                		  
                			  foreach($results as $thumbs):
                			     $wishData .= '<div class="category col-lg-6">
                					<a href='.base_url().'/products/story-books/>
                					<div class="in-category">Books</div>
                					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
                					<div class="cat-description">
                					    <span class="newtag">NEW ITEM</span>
                						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
                						
                						if($thumbs->sale_price > 0){
                			$wishData  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
                			</div>';
                			}else{
                	         $wishData  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
                			</div>';
                			}
                						$wishData .='<a href='.base_url().'/products/books/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
                					</div>
                				</div>';					 
                			  endforeach;
                			  
                			  $wishData .= '</div>';
                    } else {
                        $wishData = "No products found in the wishlist.";
                    }
                } else {
                    $wishData = "No wishlist found for the user.";
                }
                $data['quick_order'] = $wishData;
    	    
    	    	if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/quick_reorder',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/quick_reorder',$data);			
                echo view('web/includes/responsive_footer');
        		}
    	}elseif($page == 'my-reviews-uploads')
    	{
    	    
    	    $orderModel = new OrderModel();	
    	    $data['order_data'] = $orderModel->getDeliverOrdersByUser($user_id);
    	    	if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/order_history',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/order_history',$data);			
                echo view('web/includes/responsive_footer');
        		}
    	}elseif($page == 'my-wishlist')
    	{
    	   $wishListModel = new WishListModel();
            $where = "user_id = '".$user_id."'";
	    	$products = $wishListModel->where($where)->get()->getResult();
                if ($products) {
                    $db = \Config\Database::connect();
                    
                    $product_ids = [];
                
                    foreach ($products as $product) {
                        $product_ids[] = $product->product_id;
                    }
                
                    if (!empty($product_ids)) {
                        $product_ids_str = implode(',', $product_ids);
                       $db = \Config\Database::connect();	
                    	   $wishData = '<div class="category-list row">';
                			  $query   = $db->query("SELECT *, SUBSTRING_INDEX(product_images, ',', 1) as product_images FROM mft_product WHERE pid IN ($product_ids_str) ORDER BY RAND();");
                			  $results = $query->getResult();
                		  
                			  foreach($results as $thumbs):
                			     $wishData .= '<div class="category col-lg-6">
                					<a href='.base_url().'/products/story-books/>
                					<div class="in-category">Books</div>
                					<img src="'.base_url().'/uploads/products/'.$thumbs->product_images.'"></a>
                					<div class="cat-description">
                					    <span class="newtag">NEW ITEM</span>
                						<div class="cat-title text-truncate">'.$thumbs->product_name.'</div>';
                						
                						if($thumbs->sale_price > 0){
                			$wishData  .= '<div class="prod-prices cat-keyword"><span class="sale-prices"><i class="mdi mdi-currency-inr"></i>'.$thumbs->sale_price.'</span> <span class="mrp-prices"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> <span class="discounts">(SAVE '.$thumbs->discounts.'%)</span>
                			</div>';
                			}else{
                	         $wishData  .= '<div class="prod-prices cat-keyword"><span class="mrp-prices wl"> MRP <i class="mdi mdi-currency-inr"></i>'.$thumbs->product_price.'</span> 
                			</div>';
                			}
                						$wishData .='<a href='.base_url().'/products/books/'.$thumbs->cus_product_slug.'><div class="link-shop-now">BUY NOW</div></a>
                					</div>
                				</div>';					 
                			  endforeach;
                			  
                			  $wishData .= '</div>';
                    } else {
                        $wishData = "No products found in the wishlist.";
                    }
                } else {
                    $wishData = "No wishlist found for the user.";
                }
    	   
    	   
    	   
    	   
    	   
			  
			  $data['wishlistData'] = $wishData;
    	    	if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/my-wish-list',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/my-wish-list',$data);			
                echo view('web/includes/responsive_footer');
        		}
    	}else{
    	    	if( device() == 1){ 
				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/pages',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/pages',$data);			
                echo view('web/includes/responsive_footer');
        		}
    	}
			
	}
	public function single_order($order_id){        
		
		$session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
	 
    if($user_id == '')
    {
    $userModel = new UserModel();
    	 	$where = "userid = '".$session->get('user_id')."'";
    		$udata = $userModel->where($where)->first();
    	$user_id =  $udata['user_id'];
    	$userid = $uidd;
    	$session->set('user_id',$userid);
    }

		 
		helper('devices_helper'); 
	 	helper('cookie', 'url');
		$menuModel = new MenuModel();
		$page_title = 'Order History / '.$order_id;
		$pages = [ 'page_title' => ucfirst($page_title), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
		
		$data = [
		  'menus_left' => $menuModel->mainMenusLeft(),
		  'menus_right' => $menuModel->mainMenusRight(), 
		  'pages' => $pages,
		  'udata' => $udata,
		  'cdata' => $cdata,
		  'userShippingAddressData' => $userShippingAddressData,
      'ses_prodata' => $ses_prodata
		  
		  
		];
		
    	 $orderModel = new OrderModel();
    	    $data['order'] = $orderModel->getOrdersByUserFirst($order_id);
    	    if(!$data['order']){
                echo view('404');
            }else{
               if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/single_order',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/single_order',$data);			
                echo view('web/includes/responsive_footer');
        		} 
            }
    	    	
			
	}
	public function single_order_view($order_id){        
		
		$session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
	 
    if($user_id == '')
    {
    $userModel = new UserModel();
    	 	$where = "userid = '".$session->get('user_id')."'";
    		$udata = $userModel->where($where)->first();
    	$user_id =  $udata['user_id'];
    	$userid = $uidd;
    	$session->set('user_id',$userid);
    }

		 
		helper('devices_helper'); 
	 	helper('cookie', 'url');
		$menuModel = new MenuModel();
		$page_title = 'Order History / '.$order_id;
		$pages = [ 'page_title' => ucfirst($page_title), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
		
		$data = [
		  'menus_left' => $menuModel->mainMenusLeft(),
		  'menus_right' => $menuModel->mainMenusRight(), 
		  'pages' => $pages,
		  'udata' => $udata,
		  'cdata' => $cdata,
		  'userShippingAddressData' => $userShippingAddressData,
      'ses_prodata' => $ses_prodata
		  
		  
		];
		
    	 $orderModel = new OrderModel();	
    	    $data['order'] = $orderModel->getOrdersByUserFirst($order_id);
    	    if(!$data['order']){
                echo view('404');
            }else{
               if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/single_order_view',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/single_order_view',$data);			
                echo view('web/includes/responsive_footer');
        		} 
            }
    	    	
			
	}
	public function order_invoice($order_id){        
		
		$session = session();
    $ses_prodata = $session->get('user_profile_pic');
	 	$user_id =  $session->get('user_id');
	 
    if($user_id == '')
    {
    $userModel = new UserModel();
    	 	$where = "userid = '".$session->get('user_id')."'";
    		$udata = $userModel->where($where)->first();
    	$user_id =  $udata['user_id'];
    	$userid = $uidd;
    	$session->set('user_id',$userid);
    }

		 
		helper('devices_helper'); 
	 	helper('cookie', 'url');
		$menuModel = new MenuModel();
		$page_title = 'Order History / '.$order_id;
		$pages = [ 'page_title' => ucfirst($page_title), 'page_meta_title' => 'Myfirstoys: '.ucfirst($page),'page_meta_description' => 'desc','page_meta_keyword' => 'user account'];
		
		$data = [
		  'menus_left' => $menuModel->mainMenusLeft(),
		  'menus_right' => $menuModel->mainMenusRight(), 
		  'pages' => $pages,
		  'udata' => $udata,
		  'cdata' => $cdata,
		  'userShippingAddressData' => $userShippingAddressData,
      'ses_prodata' => $ses_prodata
		  
		  
		];
		
    	 $orderModel = new OrderModel();	
    	    $data['order'] = $orderModel->getOrdersByUserFirst($order_id);
    	    if(!$data['order']){
                echo view('404');
            }else{
               if( device() == 1){ 
        				
        		echo view('web/includes/header',$data);
        		//echo view('user/user_header');		
        		echo view('user/order_invoice',$data);			
                echo view('web/includes/footer');	
        		}
        		else{
        		echo view('web/includes/responsive_header',$data);
        		echo view('user/order_invoice',$data);			
                echo view('web/includes/responsive_footer');
        		} 
            }
    	    	
			
	}
	 
 public function order_invoice_email($order_id)
    {
        $dompdf = new \Dompdf\Dompdf();
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $dompdf->setOptions($options);
 $orderModel = new OrderModel();	
    	 $order = $orderModel->getOrdersByUserFirst($order_id);
    	 
	    $specificDate = strtotime($order->processed_date);
         $order_date =  date("d M Y", $specificDate);
	    $exp_delivery_date = strtotime($order->exp_delivery_date);
         $exp_delivery_date =  date("d M Y", $exp_delivery_date);
          $productImagesArray = explode(',', $order->product_images);
        $firstImage = trim($productImagesArray[0]); 
    // HTML content for the PDF
        $html = ' <div class="row">
        <div class="col-md-12">
            <table width="100%" cellspacing="0" cellpadding="0" border="0">
                <tbody>
                    <tr>
                        <td valign="top" align="center">
                            <table cellspacing="0" cellpadding="0" border="0" align="center">
                                <tbody>
                                    <tr>
                                        <td height="20"></td>
                                    </tr>
                                    <tr>
                                        <td valign="top" bgcolor="#FFFFFF" align="center" style="border-radius:8px">
                                            <table cellspacing="0" cellpadding="0" border="0">
                                                <tbody>
                                                    <tr>
                                                        <td valign="middle" height="100" align="center">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td valign="middle" align="left">
                                                                            <table cellspacing="0" cellpadding="0"
                                                                                border="0" align="left">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="middle" height="52"
                                                                                            align="center"><a
                                                                                                href="http://www.myfirstoys.com"
                                                                                                target="_blank"
                                                                                                data-saferedirecturl="https://www.google.com/url?q=http://www.myfirstoys.com"><img
                                                                                                    src="https://www.myfirstoys.com/assets/imgs/mft_logo_new.png"
                                                                                                    alt="MyFirstoys.com"
                                                                                                    height="49"
                                                                                                    style="display:block"
                                                                                                    title="MyFirstoys.com"
                                                                                                    border="0"
                                                                                                    class="CToWUd"
                                                                                                    data-bit="iit"></a>
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </td>

                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td height="25"></td>
                                                    </tr>
                                                    <tr>
                                                        <td valign="top" align="center">
                                                            <table cellspacing="0" cellpadding="0" border="0">
                                                                <tbody>
                                                                    <tr>
                                                                        <td valign="top" align="left"
                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">
                                                                            Hi! '.$order->user_firstname.',
                                                                            <br>

                                                                            <p lang="en-IN">
                                                                                <font face="Calibri, sans-serif">
                                                                                    <font size="2"><span
                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px">Thank
                                                                                            you for shopping at
                                                                                            MyFirstoys.com</span></font>
                                                                                </font>
                                                                            </p>
                                                                            <p lang="en-IN"></p>
                                                                            <p lang="en-IN" align="LEFT"><strong>
                                                                                    <font color="#000000"><span
                                                                                            style="text-decoration:none">
                                                                                            <font
                                                                                                face="Calibri, sans-serif">
                                                                                                <font size="2"><span
                                                                                                        lang="en"
                                                                                                        style="font-style:normal;font-weight:normal;font-family:arial,helvetica,sans-serif;font-size:13px">We
                                                                                                        had
                                                                                                        like to let you
                                                                                                        know
                                                                                                        that the
                                                                                                        following
                                                                                                        item(s) in your
                                                                                                        order
                                                                                                        will be shipped
                                                                                                        soon.
                                                                                                        Once these
                                                                                                        item(s) will
                                                                                                        be shipped, we
                                                                                                        will send
                                                                                                        you an email
                                                                                                        notifying
                                                                                                        the shipment and
                                                                                                        tracking details
                                                                                                        along
                                                                                                        with the
                                                                                                        expected
                                                                                                        delivery date
                                                                                                    </span></font>
                                                                                            </font>
                                                                                        </span></font>
                                                                                </strong></p>
                                                                            <p lang="en-IN"></p> Order Placed
                                                                            on:'.$order_date.'
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td height="15"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td height="15">
                                                                            <table cellspacing="0" cellpadding="0"
                                                                                border="0">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td valign="top"
                                                                                            bgcolor="#dddddb"
                                                                                            align="center">
                                                                                            <table cellspacing="1"
                                                                                                cellpadding="1"
                                                                                                border="0">
                                                                                                <tbody>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            height="45"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans- serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Product
                                                                                                            Details
                                                                                                        </td>

                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            MRP</td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Discount
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Qty.</td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Sub Total
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#eaeae7"
                                                                                                            align="center"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#2b2b2b">
                                                                                                            Tentative<br>
                                                                                                            Delivery
                                                                                                            Date</td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            height="120"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center">
                                                                                                            <table
                                                                                                                cellspacing="0"
                                                                                                                cellpadding="0"
                                                                                                                border="0">
                                                                                                                <tbody>
                                                                                                                    <tr>
                                                                                                                        <td valign="middle"
                                                                                                                            align="left"
                                                                                                                            rowspan="2">
                                                                                                                            <img width="52"
                                                                                                                                src="'.base_url('uploads/products/' . $firstImage).'"
                                                                                                                                class="CToWUd"
                                                                                                                                data-bit="iit">
                                                                                                                        </td>
                                                                                                                        <td valign="middle"
                                                                                                                            bgcolor="#FFFFFF"
                                                                                                                            align="left"
                                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding-left:10px">
                                                                                                                            <a href="'.base_url('products/' . $order->product_slug).'"
                                                                                                                                target="_blank"
                                                                                                                                data-saferedirecturl="https://www.google.com/url?q=https://www.Firstcry.com/RISING-STEP/Rising-Step-Battery-Operated-Bullet-Train-Toy-Set-Game-with-Tracks-and-Signals-Multicolor-(minqty-1)/9933252/Product-Detail?ref2%3DorderMail&amp;source=gmail&amp;ust=1706627751633000&amp;usg=AOvVaw0IMn402Uaw-pEH23Y8A-U9">
                                                                                                                                '.$order->product_name.'
                                                                                                                            </a>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <tr>
                                                                                                                        <td valign="middle"
                                                                                                                            bgcolor="#FFFFFF"
                                                                                                                            align="left"
                                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$order->product_value.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$order->discount.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            '.$order->product_count.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Rs.'.$order->amount.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="center"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            '.$exp_delivery_date.'
                                                                                                        </td>
                                                                                                    </tr>

                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            rowspan="7"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px 10px 10px 40px">
                                                                                                            <strong>Shipping
                                                                                                                Address:</strong><br>
                                                                                                            '.$order->user_firstname.'&nbsp;
                                                                                                            '.$order->user_lastname.',
                                                                                                            <br>
                                                                                                            '.$order->street_name.',
                                                                                                            '.$order->city_name.',
                                                                                                            '.$order->pincode.',
                                                                                                            '.$order->country.'<br>Mobile
                                                                                                            No.:
                                                                                                            '.$order->mobile_number.'
                                                                                                        </td>
                                                                                                        <td valign="middle"
                                                                                                            height="20"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px">
                                                                                                            Item(s)
                                                                                                            Subtotal:
                                                                                                            Rs.
                                                                                                            '.$order->product_value.'
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            height="20"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;padding:10px"
                                                                                                            colspan="3">
                                                                                                            Estimated
                                                                                                            GST:(+)
                                                                                                            Rs.
                                                                                                            '.$order->estimated_gst.'
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                    <tr>
                                                                                                        <td valign="middle"
                                                                                                            bgcolor="#FFFFFF"
                                                                                                            align="left"
                                                                                                            colspan="3"
                                                                                                            style="font-family:arial,helvetica,sans-serif;font-size:16px;font-weight:bold;text-decoration:none;color:#2b2b2b;padding:10px">
                                                                                                            Grand Total:
                                                                                                            Rs.
                                                                                                            '.$order->amount.'
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>

                                                                    <tr>
                                                                        <td height="25"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td valign="top" align="left"
                                                                            style="font-family:arial,helvetica,sans-serif;font-size:13px;font-weight:normal;text-decoration:none;color:#4a4a4a;line-height:1.5em">

                                                                            <span style="color:#e73131">P.S. - Please
                                                                                make sure
                                                                                that you are available to collect your
                                                                                Order at
                                                                                the designated Shipping Address at the
                                                                                time of
                                                                                delivery. </span> <br>
                                                                            <br>
                                                                            Best Regards,<br>
                                                                            Team MyFirstoys
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td height="10"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>';
    
        // Load HTML to Dompdf
        $dompdf->loadHtml($html);
    
        // Set paper size
        $dompdf->setPaper('A4', 'portrait');
    
        // Render PDF (first rendering call is required to set font metrics)
        $dompdf->render();
    
        // Get the generated PDF content
        $output = $dompdf->output();
    
        // Set the file name
        $filename = 'invoice-'.$order->order_id.'.pdf';
    
        // Set headers to force download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . strlen($output));
    
        // Output the PDF content
        echo $output;
    }
	public function store_locator(){        
	
		$pagesModel = new PagesModel();
		$homepageModel = new HomepageModel();
		$bannerModel = new BannerModel();
		$menuModel = new MenuModel();
		
		helper('devices_helper');
		helper('cookie', 'url');
		
		$pages = $pagesModel->where('is_home', 1)->first();	
			$data = [ 
				'menus_left' => $menuModel->mainMenusLeft(),
				'menus_right' => $menuModel->mainMenusRight(),
				'pages' => $pages
				
		    ];			

		
		echo view('web/includes/header',$data);
	
		echo view('web/store_locator',$data);			
		
        echo view('web/includes/footer');	
		
		
	}
	
	public function blogs(){        
		
		$pagesModel = new PagesModel();
		$homepageModel = new HomepageModel();
		$bannerModel = new BannerModel();
		$menuModel = new MenuModel();
		
		helper('devices_helper');
		helper('cookie', 'url');
		
		$db = \Config\Database::connect();
			
			//bloglist
			$blogs = '<div class="category-list">';
			  $query   = $db->query("SELECT * FROM `mft_pages` WHERE page_type = 'post' ORDER BY date_created DESC");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):
			     $blogs .= '<div class="category">
			        <p class="blog-head">'.$thumbs->page_title.'</p>
					<img src="'.base_url().'/uploads/images/'.$thumbs->page_feature_image.'" class="img-fluid">
					<div class="cat-description">
					    <div class="col-md-12 pagecontents single-blog">'.$thumbs->page_content.'</div>
					</div>
					<div class="d-flex-between">
					<div class="posted"><span>'.date('jS M Y', strtotime($thumbs->date_created)).' By MyFirsToys</span></div>
					<div class="read-more"><a href="'.base_url().'/blog/'.$thumbs->page_slug.'">Read more...</a></div>
					</div>
				</div>';					 
			  endforeach;
			  
			  $blogs .= '</div>';
			  
			  
			  $topblogs = '<div class="category-list">';
			  $query   = $db->query("SELECT * FROM `mft_pages` WHERE page_type = 'post' ORDER BY date_created DESC LIMIT 5");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):
			     $topblogs .= '<ul class="blog-list">
					<li>
					    <a href="'.base_url().'/blog/'.$thumbs->page_slug.'"><div class="pagecontents">'.$thumbs->page_title.'</div></a>
					</li>
				</ul>';					 
			  endforeach;
			  
			  $topblogs .= '</div>';
			  
			  $wherepg = "page_meta_slug = '$page' OR page_slug = '$page'";
			  $pages = $pagesModel->where($wherepg)->first();	
			  $data = [ 
				'menus_left' => $menuModel->mainMenusLeft(),
				'menus_right' => $menuModel->mainMenusRight(),
				'pages' => $pages,
				'blogs' => $blogs,
				'topblogs' => $topblogs
 				
		    ];	
				
		echo view('web/includes/header',$data);
		
		echo view('web/blogs',$data);			
		
        echo view('web/includes/footer');	
				
	}
	
	//single blog page
	public function blog($page){        
		
		$pagesModel = new PagesModel();
		$homepageModel = new HomepageModel();
		$bannerModel = new BannerModel();
		$menuModel = new MenuModel();
		
		helper('devices_helper');
		helper('cookie', 'url');
		
		$db = \Config\Database::connect();
			
			//bloglist
			$blogs = '<div class="category-list">';
			  $query   = $db->query("SELECT * FROM `mft_pages` WHERE page_type = 'post' AND page_slug = '$page' ");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):
			     $blogs .= '<div class="category">
			        <p class="blog-head">'.$thumbs->page_title.'</p>
					<img src="'.base_url().'/uploads/images/'.$thumbs->page_feature_image.'" class="img-fluid">
					<div class="posted"><span>'.date('jS M Y', strtotime($thumbs->date_created)).' By MyFirsToys</span></div>
					<div class="cat-description">
					    <div class="col-md-12 pagecontents">'.$thumbs->page_content.'</div>
					</div>
					<div class="share">
					<h5>Share this:</h5>
					<a href="https://www.facebook.com/sharer/sharer.php?u='.base_url().'/'.$thumbs->page_slug.'" target="_blank" class="sh-icon"><i class="fab fa-facebook-square"></i>Facebook</a>
					<a href="https://twitter.com/intent/tweet?text=Blog&url='.base_url().'/'.$thumbs->page_slug.'" target="_blank" class="sh-icon"><i class="fab fa-twitter-square"></i>Twitter</a>
					<a href="https://wa.me/?text=Blog%20'.base_url().'/'.$thumbs->page_slug.'" target="_blank" class="sh-icon"><i class="fab fa-whatsapp-square"></i>Whatsapp</a>
					<a href="https://www.reddit.com/submit?url='.base_url().'/'.$thumbs->page_slug.'&title=Blog" target="_blank" class="sh-icon"><i class="fab fa-reddit-alien"></i>Reddit</a>
					</div>
				</div>';					 
			  endforeach;
			  
			  $blogs .= '</div>';
			  
			  
			  $topblogs = '<div class="category-list">';
			  $query   = $db->query("SELECT * FROM `mft_pages` WHERE page_type = 'post' ORDER BY date_created DESC LIMIT 5");
			  $results = $query->getResult();
			  
			  foreach($results as $thumbs):
			     $topblogs .= '<ul class="blog-list">
					<li>
					    <a href="'.base_url().'/blog/'.$thumbs->page_slug.'"><div class="pagecontents">'.$thumbs->page_title.'</div></a>
					</li>
				</ul>';					 
			  endforeach;
			  
			  $topblogs .= '</div>';
			  
			  $wherepg = "page_meta_slug = '$page' OR page_slug = '$page'";
			  $pages = $pagesModel->where($wherepg)->first();	
			  $data = [ 
				'menus_left' => $menuModel->mainMenusLeft(),
				'menus_right' => $menuModel->mainMenusRight(),
				'pages' => $pages,
				'blogs' => $blogs,
				'topblogs' => $topblogs
 				
		    ];	
				
		echo view('web/includes/header',$data);
		
		echo view('web/single-blog',$data);			
		
        echo view('web/includes/footer');	
				
	}
	
	
	public function view($page){	
		
		helper('cookie', 'url');
		
		// logout user
		if($page=='logout'){
							
			$session = session();
			$session->destroy();
			return redirect()->to(base_url().'/useraccount/login');	
						
		};
		
		
		
		// ADD TO CART FUNC...
		if($page=='addtocart'){
			
			$pid = $this->request->getVar('pid');
			// add product to cart
			helper('cart');
			$db = \Config\Database::connect();
		    $productModel = new ProductModel();
		    $categoryModel = new CategoryModel();
			
			// check duplicate
			
            $product = $productModel->where('pid',$pid)->first();
			// Add product to the cart
			$data = array(
				'id'    => $product['pid'],
				'qty'    => 1,
				'price'    => $product['sale_price'],
				'name'    => $product['product_name'],
				'image' => $product['product_images']
			);
			//$this->cart->insert($data);
			
			//echo 'added to cart!';
			
			
			$data['cartItems'] = $this->cart->contents();			
			
		};
		
		
		// get requested page
		$db = \Config\Database::connect();
        $pagesModel = new PagesModel();
		$bannerModel = new BannerModel();
		$menuModel = new MenuModel();
		
		$wherepg = "page_meta_slug = '$page' OR page_slug = '$page'";
		$pages = $pagesModel->where($wherepg)->first();			
		
		if(!empty($pages['page_slug'])){
				
				$active_status = $pages['active_status'];
				$page_slider = $pages['page_slider'];
				
				// if slider added
				if(!empty($page_slider)){					
					$where_bnr = " active_status = 1 AND slide_parent_id = '$page_slider' ";
					$sliders = $bannerModel->where($where_bnr)->orderBy('id', 'ASC')->findAll();
				}else{
					$sliders = '';
				}
					$session = session();
				$userModel = new UserModel();
				$userShippingAddressModel = new UserShippingAddressModel();
        	 	$where = "user_id = '".$session->get('user_id')."'";
        		$udata = $userModel->where($where)->first();
        		$ushippingdata = $userShippingAddressModel->where($where)->first();
        // 		var_dump($ushippingdata);
				$data = [
					  'menus_left' => $menuModel->mainMenusLeft(),
					  'menus_right' => $menuModel->mainMenusRight(),
					  'pages' => $pages,
					  'udata' => $udata,
					  'ushippingdata' => $ushippingdata,
					  'sliders' => $sliders,
				];				
				
				
				if($active_status == 1){
					
				    if($page == 'cart'){
						
						// get wishlist						
						$listWishes = unserialize(get_cookie('wishList'));
						if(!empty($listWishes)){							
												
							$prods = implode(',',$listWishes);
						    $wishesQuery = $db->query("SELECT * FROM mft_product WHERE pid IN ($prods)");
		                    $wLists = $wishesQuery->getResult();
							$shortlist_count = count($listWishes);								  

						}else{
							// no products in wishlist.
							$wLists = '';
							$shortlist_count = 0;
						}
						
						
						// CART	
						$curcartItems = unserialize(get_cookie('cartItems'));
						if(!empty($curcartItems)){
							
							$prods = "";
							foreach ($curcartItems as $pid) {
								$prods != "" && $prods .= ",";
								$prods .= $pid[0];
							 }
							
						    $cartQuery = $db->query("SELECT * FROM mft_product WHERE pid IN ($prods)");
		                    $cartLists = $cartQuery->getResult();
							$cart_count = count($curcartItems);							  

						}else{
							// no products in cart.
							$cartLists = '';
							$cart_count = 0;
						}
						
						
						// cart page
						$data2 = [ 
						      'wLists' => $wLists,
							  'cartLists' => $cartLists,
							  'cart_count' => $cart_count,
							  'shortlist_count' => $shortlist_count
						];
						
						$datas = array_merge($data, $data2);
						
						echo view('web/shopping_cart',$datas);
						
						
					}elseif($page == 'order-confirmed'){
						
						delete_cookie('cartItems');
						
						echo view('web/includes/header',$data);
						echo view('web/order_confirmed',$data);
						echo view('web/includes/footer');
						
					}else{
						
						echo view('web/includes/header',$data);
						echo view('web/pages',$data);
						echo view('web/includes/footer');
					
					}
					
				}else{
					
					echo view('404');
					
				}
				
		}else{
			
			//echo base_url();
			echo view('404');
			
		}
		
    }
	
}

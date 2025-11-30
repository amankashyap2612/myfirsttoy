<?php 
namespace App\Models;  
use CodeIgniter\Model;
use App\Models\UserNotificationModel;

  
class MenuModel extends Model{
	
    protected $table = 'mft_menus';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'menu_type',
		'menu_parent',
		'is_parent_cat',
		'block_name',
		'menu_title',
		'menu_url',
		'menu_target',
		'menu_order',		
		'active_status'
    ];	
	


public function mainMenusRight(){
	
	$session = session();
	
	
	$menus_right = '<ul class="mainMenus tpmenu">';
	$menus_right .= '<li class="mprm"><a href="'.base_url().'/store_locator"> Find Stores</a></li>';
	$menus_right .= '<li class="mprm"><a href="'.base_url().'/useraccount/order-history"> Track Order</a></li>';
	$menus_right .= '<li class="mprm"><a href="'.base_url().'/blogs"> Blogs</a></li>';
	
	$menus_right .= '<li class="mprm"><a href="'.base_url().'/useraccount/myshortlist"><i class="fas fa-heart"></i> My Wishlist</a></li>';
	
	if(!empty($session->get('user_firstname'))){
		
	 $menus_right .= '<li class="mprm has-child">
	       <a href="'.base_url().'/useraccount/profile">
		   <strong>Hi </strong>'.substr($session->get('user_firstname'),0,6).'! <i class="mdi mdi-chevron-down"></i>
		   </a> 
		  
		  <ul class="userMenu" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">';
		  
		  if($session->get('login_type')=='customer'){
			  
			  $menus_right .= '<li><a href="'.base_url().'/useraccount/profile"><i class="fas fa-user-circle menu-icon"></i> My Profile</a></li>';
			  $menus_right .= '<li><a href="'.base_url().'/useraccount/order-history"><i class="fas fa-history menu-icon"></i> Order History</a></li>';
			  $menus_right .= '<li><a href="'.base_url().'/useraccount/manage-returns"><i class="fas fa-undo-alt menu-icon"></i> Manage Returns</a></li>';
			  $menus_right .= '<li><a href="'.base_url().'/useraccount/quick-reorder"><i class="fas fa-retweet menu-icon"></i> Quick Reorder</a></li> ';                               
			  $menus_right .= '<li><a href="'.base_url().'/useraccount/my-reviews-uploads"><i class="fas fa-quote-right menu-icon"></i> My Reviews &amp; Uploads</a></li>';
			  $menus_right .= '<li><a href="'.base_url().'/useraccount/my-wishlist"><i class="fas fa-filter menu-icon"></i> My Wishlist</a></li>';
			  $menus_right .= '<li><a href="'.base_url().'/useraccount/chat-with-us"><i class="fas fa-comments menu-icon"></i> Chat with us</a></li>';
			  $menus_right .= '<li class="mb-3"><a href="'.base_url().'/logout" class="text-danger"><i class="fas fa-sign-out-alt"></i></i> Logout</a></li>';
		  
		  }elseif($session->get('login_type')=='admin'){
			  
			  $menus_right .= '<li><a href="'.base_url().'/admin/dashboard">Dashboard</a></li>';
			  $menus_right .= '<li><a href="'.base_url().'/admin/logout" class="text-danger">Logout</a></li>';
		   
		  }elseif($session->get('login_type')=='vendor'){
			  
			  $menus_right .= '<li><a href="'.base_url().'/vendor/dashboard">Dashboard</a></li>';
			  $menus_right .= '<li><a href="'.base_url().'/vendor/logout" class="text-danger">Logout</a></li>';
		  };
		  
		  $menus_right .= '</ul></li>';
		
	}else{
		
	$menus_right .= '<li class="mprm"><a href="'.base_url().'/useraccount/login"><i class="fas fa-user-circle"></i> Login/Register</a></li>';
	
	}
	 
	$menus_right .= '<li class="mprm has-child noti" style="padding-right:10px;">
	       <a href="#">
	       <span class="noti-count">0</span>
		   <strong><i class="mdi mdi-bell"></i></strong>
		   </a> 
		  
		  <ul class="userNoti" id="user_notification"  style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">';
		  
			 
		  
		    $menus_right .= '</ul></li>';
	
	return $menus_right;
	
}

public function mainMenusLeft(){
	
		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 17 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		$menus_left = '<ul class="mainMenus" style="display:flex;justify-content:space-around;">	

        
		<li class="mprm has-child" id="myBtn" style="display:none;">
		<a href="#" class="">All Categories</a>
		

		<!-- The Modal -->
		<div id="mdmstart" class="" style="display:none"></div>
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    
  


		<div class="col-sm-12">
		
        <!-- TABS PRESENTATION -->
<section class="blok">
<div class="blok-body">
<div class="row">
  <!-- Nav tabs -->
  <div class="col-sm-2 p-0">
  <ul class="nav nav-pills">
  <li>ALL CATEGORIES</li>
  <li class="active"><a href="#tab-1" data-toggle="tab">All Toys</a></li>
  <li><a href="#tab-2" data-toggle="tab">Popular Toys</a></li>
  <li><a href="#tab-3" data-toggle="tab">Toys & Games</a></li>
  <li><a href="#tab-4" data-toggle="tab">Ride-Ons & Cycles</a></li>
  <li><a href="#tab-5" data-toggle="tab">Sports & Outdoor</a></li>
  <li><a href="#tab-6" data-toggle="tab">Baby Gear & Utility</a></li>
  <li><a href="#tab-7" data-toggle="tab">School & Travel</a></li>
  <li><a href="#tab-8" data-toggle="tab">Gadgets</a></li>
  <li><a href="#tab-9" data-toggle="tab">Nursery Rhymes</a></li>
  </ul>
  </div>
<!-- Tab panes -->
<div class="tab-content well col-sm-10" style="height: 360px;overflow-y: scroll;">
   <a hef="" class="allup">ALL</a>
   <span class="arrowup"></span>
   
  <div class="tab-pane active" id="tab-1">
       <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 105 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/all-toys?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/all-toys?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/all-toys?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/favourite.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
  </div>
  
  <div class="tab-pane" id="tab-2">
       <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent =  120";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/popular-toys?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/popular-toys?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/popular-toys?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/bayfav1.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
  </div>
  
  <div class="tab-pane" id="tab-3">
       <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 20 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/games-and-toys?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/games-and-toys?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/games-and-toys?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/toysngames1.jpg" alt="0-18 months">
		</a>
		</div>
		</div>     
  </div>
  
  <div class="tab-pane" id="tab-4">
       <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 29 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/ride-ons-and-cycles?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/rideone1.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
  </div>
   
   <div class="tab-pane" id="tab-5">
        <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 21 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/sports-and-outdoor?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>

		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/sports1.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
   </div>
   
   <div class="tab-pane" id="tab-6">
        <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 30 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/baby-gear-and-utility?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/babygear1.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
   </div>
   
   <div class="tab-pane" id="tab-7">
        <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 40 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/school-and-travel?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/school-and-travel?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/school-and-travel?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/schooltravel.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
   </div>
   
   <div class="tab-pane" id="tab-8">
        <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 42 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/gadgets?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/gadgets?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/gadgets?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/babygadgets2.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
   </div>
   
   <div class="tab-pane" id="tab-9">
        <div class="row">
         <div class="col-sm-2 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 133 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/nursery-rhymes?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/nursery-rhymes?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/nursery-rhymes?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Amar Chitra Katha</li>
        <li>Tinkle</li>
		<li>Karadi Tales</li>
		<li>Pratham Books</li>
		<li>Tulika Publishers</li>
		<li>FunOKPlease</li>
		<li>Little Latitude</li>
		<li>Scholastic India</li>
		</ul>
		</div>
		<div class="col-sm-4">
		<a href="#"><img class="img-fluid" src="'.base_url().'/uploads/images/menus/nurseryrhymes1.jpg" alt="0-18 months">
		</a>
		</div>
		</div>
   </div>
   
</div>
  </div><!-- //row -->
</div><!-- blok-body // -->
</section><!-- // blok -->
<!-- TABS PRESENTATION // -->

       ';
		$menus_left .= '</div>';
		
		$menus_left .= '</div>';
			     
		$menus_left .= '</div>';
		
		
		$menus_left .= '</li>';

		
		
		$menus_left .= '<li class="mprm has-child" id="alltoy">
		<a href="#" class="">All Toys <i class="mdi mdi-chevron-down"></i></a>
		<div class="child-menu">
		
		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>
		
		   <a href="https://www.myfirstoys.com/products/action-games-and-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Actions And Games Toys</a>
		   <a href="https://www.myfirstoys.com/products/sport-and-games-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Sport And Games Toys</a>
		   <a href="https://www.myfirstoys.com/products/soft-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Soft Toys</a>
		   <a href="https://www.myfirstoys.com/products/games-and-puzzles/magnetic-puzzles" class="text-dark" style="display:block;font-weight:300;padding:0;">Puzzles Toys</a>
		   <a href="https://www.myfirstoys.com/products/dolls-and-playsets" class="text-dark" style="display:block;font-weight:300;padding:0;">Doll And Doll House Toys</a>
		   <a href="https://www.myfirstoys.com/products/baby-utility/bath-toys-for-kids" class="text-dark" style="display:block;font-weight:300;padding:0;">Bath Toys</a>
		   <a href="" class="text-dark" style="display:block;font-weight:300;padding:0;">Learning And Educational</a>
		   <a href="https://www.myfirstoys.com/products/role-and-pretend-play-toys/plastic-3-in-1-portable-kitchen-play-set-toy-for-boys-and-girls" class="text-dark" style="display:block;font-weight:300;padding:0;">Kitchen Set Toys</a>
		   <a href="https://www.myfirstoys.com/products/ride-ons" class="text-dark" style="display:block;font-weight:300;padding:0;">Swing And Ride Toys</a>
		   <a href="https://www.myfirstoys.com/products/outdoor-sports/beach-play-set-for-kids-sand-molds-toys-for-toddlers-gardening-playset-outdoor-tool-kit-made-in-india-selfie-beach-set---myfirstoys" class="text-dark" style="display:block;font-weight:300;padding:0;">Play Dough, Sand</a>
		   <a href="https://www.myfirstoys.com/products/music-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Musical Toys</a>
		   <a href="https://www.myfirstoys.com/products/gadgets" class="text-dark" style="display:block;font-weight:300;padding:0;">Gadgets Toys</a>
        
		 </div>

		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/all-toys?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/all-toys?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/all-toys?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/all-toys?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/all-toys?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/all-toys"><img class="img-banner" src="'.base_url().'/uploads/images/menus/favourite.jpg" alt="0-18 months">
		</a>
		</div>
		</div>    
		
		</div>
		</li>';	
		
		
		$menus_left .= '<li class="mprm has-child" id="poptoy">
		<a href="#" class="">Popular Toys <i class="mdi mdi-chevron-down"></i></a>
		<div class="child-menu">
		    		<div class="row">
         <div class="col-sm-3 categ" style="padding-right:0;">
		   <h5>SHOP BY CATEGORY</h5>
           <a href="https://www.myfirstoys.com/products/music-toys/dancing-cactus-singing-plush-toy" class="text-dark" style="display:block;font-weight:300;padding:0;">Dancing Cactus Toy</a>
		   <a href="https://www.myfirstoys.com/products/outdoor-sports/air-power-soccer-football-hover-disc-toy" class="text-dark" style="display:block;font-weight:300;padding:0;">Hoover Football Indoor Soccer</a>
		   <a href="https://www.myfirstoys.com/products/dolls-and-playsets/plush-dog-baby-toy" class="text-dark" style="display:block;font-weight:300;padding:0;">Plush Baby Toy With Lights Music</a>
		   <a href="https://www.myfirstoys.com/products/construction-and-building-toys/excavator-construction-toys-for-kidspack" class="text-dark" style="display:block;font-weight:300;padding:0;">Engineering Automobile Construction Car</a>
		   <a href="https://www.myfirstoys.com/products/audio/walkie-talkie-for-kids" class="text-dark" style="display:block;font-weight:300;padding:0;">Walkie Talkie Toys For Kids</a>
		   <a href="https://www.myfirstoys.com/products/role-and-pretend-play-toys/pioneer-bot-robot-colorful-lights-and-music-all-direction-movement-dancing-robot-toys-for-boys-and-girls-multi-colour---myfirstoys" class="text-dark" style="display:block;font-weight:300;padding:0;">Bot Dancing Robot Toy</a>
		   <a href="https://www.myfirstoys.com/products/outdoor-sports/airplane-launcher-toy-catapult-plane-gun-for-kids-outdoor-toy-one-click-ejection-4-pcs-glider-foam-planes-toy-airplanes-birthday-gifts-multi-color---myfirstoys-" class="text-dark" style="display:block;font-weight:300;padding:0;">Airplane Launcher Gun Toy</a>
		   <a href="https://www.myfirstoys.com/products/activity-kits-and-toys/roll-swirling-tower-for-baby-and-toddler-educational-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Roll Swirling Tower For Baby Toy</a>
		   <a href="https://www.myfirstoys.com/products/soft-toys/super-soft-plush-animal-unicorn-toy-soft-stuffed-for-kids" class="text-dark" style="display:block;font-weight:300;padding:0;">Unicorn Teddy Bear Plush Soft Toy</a>
		   <a href="https://www.myfirstoys.com/products/activity-kits-and-toys/intelligent-talking-tom-cat-speaking-robot-cat" class="text-dark" style="display:block;font-weight:300;padding:0;">Intelligent Talking Tom Cat Toy</a>
		   <a href="https://www.myfirstoys.com/products/dolls-and-playsets/dream-palace-doll-house" class="text-dark" style="display:block;font-weight:300;padding:0;">Dream Palace Doll House</a>
		   <a href="https://www.myfirstoys.com/products/activity-kits-and-toys/octopus-sitting-plush-soft-toy-cute-kids-animal-home-decor-boysgirls-17-cm---myfirstoys-" class="text-dark" style="display:block;font-weight:300;padding:0;">Octopus Sitting Plush Soft Toy</a>
        
		 </div>

		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/popular-toys?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/popular-toys?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/popular-toys?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/popular-toys?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/popular-toys?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/popular-toys"><img class="img-banner" src="'.base_url().'/uploads/images/menus/bayfav1.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';
		
		
		$menus_left .= '<li class="mprm has-child" id="toy">
		<a href="#" class="">Toys & Games <i class="mdi mdi-chevron-down"></i></a>
		<div class="child-menu">
		    		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>

           <a href="https://www.myfirstoys.com/products/action-games-and-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Action Games & Toys</a>
		   <a href="https://www.myfirstoys.com/products/construction-and-building-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Construction & Building Toys</a>
		   <a href="" class="text-dark" style="display:block;font-weight:300;padding:0;">Infant & Pre-School Toys</a>
		   <a href="https://www.myfirstoys.com/products/music-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Music</a>
		   <a href="" class="text-dark" style="display:block;font-weight:300;padding:0;">Games & Puzzles</a>
		   <a href="https://www.myfirstoys.com/products/soft-toys" class="text-dark" style="display:block;font-weight:300;padding:0;">Soft Toys</a>
		   <a href="https://www.myfirstoys.com/products/ride-ons" class="text-dark" style="display:block;font-weight:300;padding:0;">Vehicles & Tracksets</a>
		   <a href="" class="text-dark" style="display:block;font-weight:300;padding:0;">Activity Kits & Toys</a>
		   <a href="https://www.myfirstoys.com/products/dolls-and-playsets" class="text-dark" style="display:block;font-weight:300;padding:0;">Dolls & Playsets</a>
		   
		 </div>
		 	
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/games-and-toys?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/games-and-toys?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/games-and-toys?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/games-and-toys?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/games-and-toys"><img class="img-banner" src="'.base_url().'/uploads/images/menus/toysngames1.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';
		
		
		$menus_left .= '<li class="mprm has-child" id="rideon">
		<a href="#" class="">Ride-Ons & Cycles <i class="mdi mdi-chevron-down"></i></a>
        <div class="child-menu">
		    		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 29 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/ride-ons-and-cycles?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/ride-ons-and-cycles?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/ride-ons-and-cycles"><img class="img-banner" src="'.base_url().'/uploads/images/menus/rideone1.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';
		
		
		
		$menus_left .= '<li class="mprm has-child" id="sports1">
		<a href="#" class="">Sports & Outdoor <i class="mdi mdi-chevron-down"></i></a>
		<div class="child-menu">
		   		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent =  21";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/sports-and-outdoor?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/sports-and-outdoor?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/sports-and-outdoor"><img class="img-banner" src="'.base_url().'/uploads/images/menus/sports1.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';


		$menus_left .= '<li class="mprm has-child" id="baby1">
		<a href="#" class="">Baby Gear & Utility <i class="mdi mdi-chevron-down"></i></a>
	    <div class="child-menu">
		    		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent = 30 ";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/baby-gear-and-utility?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/baby-gear-and-utility?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/baby-gear-and-utility"><img class="img-banner" src="'.base_url().'/uploads/images/menus/babygear1.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';
		
		
		$menus_left .= '<li class="mprm has-child" id="school1">
		<a href="#" class="">School & Travel <i class="mdi mdi-chevron-down"></i></a>
		<div class="child-menu">
		   		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent =  40";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/school-and-travel?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/school-and-travel?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/school-and-travel?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/school-and-travel?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/school-and-travel"><img class="img-banner" src="'.base_url().'/uploads/images/menus/schooltravel.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';
				
		
		$menus_left .= '<li class="mprm has-child" id="gadget1">
		<a href="#" class="">Gadgets <i class="mdi mdi-chevron-down"></i></a>
		<div class="child-menu">
		   		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent =  42";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/gadgets?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/gadgets?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/gadgets?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/gadgets?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/gadgets?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Fisher Price</li>
        <li>Intelligent</li>
		<li>Baby Hug</li>
		<li>Intelliskills</li>
		<li>Intellibaby</li>
		<li>Fab n Funky</li>
		<li>Hotwheels</li>
		<li>Disney</li>
		<li>Barbie</li>
		<li>Giggles</li>
		<li>Lego</li>
		<li>Hamleys</li>
		<li>Nerf</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/gadgets"><img class="img-banner" src="'.base_url().'/uploads/images/menus/babygadgets2.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';
		
		$menus_left .= '<li class="mprm has-child" id="fashion1">
		<a href="#" class="">Nursery Rhymes <i class="mdi mdi-chevron-down"></i></a>
		<div class="child-menu">
		    		<div class="row">
         <div class="col-sm-3 categ">
		   <h5>SHOP BY CATEGORY</h5>';
		 		$menuModel = new MenuModel();
		$wherechildparent = "menu_type = 'topmenu' AND menu_parent =  133";
		$data['childparents'] = $menuModel->where($wherechildparent)->orderBy('menu_order', 'ASC')->findAll();
		
		if($data['childparents']){
		foreach($data['childparents'] as $childpt):
		
		$menus_left .= '<a href="'.$childpt['menu_url'].'" class="text-dark" style="display:block;font-weight:300;padding:0;">'.$childpt['menu_title'].'</a>';
	
		endforeach;
		}
		$menus_left .= '</div>
		<div class="col-sm-2">
		<h5>SHOP BY AGE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/nursery-rhymes?age=0-18 Months">0-18 Months</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=18-36 Months">18-36 Months</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=3-5 Years">3-5 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=5-7 Years">5-7 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=7-9 Years">7-9 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=9-12 Years">9-12 Years</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?age=12 Years">12+ Years</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY PRICE</h5>
		<ul class="list">
		<li><a href="'.base_url().'/products/nursery-rhymes?price=1-250">All Under 250</a></li>
        <li><a href="'.base_url().'/products/nursery-rhymes?price=250-500">All Under 500</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=500-1000">All Under 1000</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=1000-2000">All Under 2000</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=2000-5000">All Under 5000</a></li>
		<li><a href="'.base_url().'/products/nursery-rhymes?price=5000 and above">Above 5000</a></li>
		</ul>
		</div>
		<div class="col-sm-2">
		<h5>SHOP BY BRANDS</h5>
		<ul class="list">
		<li>Amar Chitra Katha</li>
        <li>Tinkle</li>
		<li>Karadi Tales</li>
		<li>Pratham Books</li>
		<li>Tulika Publishers</li>
		<li>FunOKPlease</li>
		<li>Little Latitude</li>
		<li>Scholastic India</li>
		</ul>
		</div>
		<div class="col-sm-3">
		<a href="'.base_url().'/products/nursery-rhymes"><img class="img-banner" src="'.base_url().'/uploads/images/menus/nurseryrhymes1.jpg" alt="0-18 months">
		</a>
		</div>
		</div> 
		</div>
        </li>';
		
		$menus_left .= '<li class="mprm has-child" id="premium">
		<a href="#" class="">Premium Toys <i class="mdi mdi-chevron-down"></i></a>';
		$menus_left .= '</li>';
		
		
		$menus_left .= '</ul>';
		
		return $menus_left;
		
		
		
		
}



}




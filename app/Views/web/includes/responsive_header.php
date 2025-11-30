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
<meta name="robots" content="index,follow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
<link href="<?php echo base_url();?>/assets/css/app-main.css?v=<?php echo rand();?>" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/css/topmenus.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/fontawesome/css/all.min.css" rel="stylesheet" type="text/css" media="all"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.1/assets/owl.carousel.min.css">
<link href="<?php echo base_url();?>/assets/mdi/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" media="all"/>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-PSRWQCLCLE"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/app.js?v=<?php echo rand();?>"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/float-panel.js"></script>
<script type="text/javascript">
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-PSRWQCLCLE');
</script>
</head>
<body>
<div class="bg-white pt-3 pb-2 motopblock">
<div class="container">
<div class="row">
<div class="col-1">
<div class="side_menu">
<div class="burger_box">
<div class="menu-icon-container">
<a href="#" class="menu-icon js-menu_toggle closed">
<span class="menu-icon_box">
<span class="menu-icon_line menu-icon_line--1"></span>
<span class="menu-icon_line menu-icon_line--2"></span>
<span class="menu-icon_line menu-icon_line--3"></span>
</span>
</a>
</div>
</div>
<a href="#">
<div class="menu-header">
<div class="profile-img">
<?php 
if(!empty($session->get('user_profile_pic'))){
	echo '<img src="'.base_url().'/uploads/users/customer/'.$session->get('user_profile_pic').'" alt="user profile">';
}else{
	echo '<img src="'.base_url().'/assets/imgs/default-user-icon.png" alt="user profile">';
}?>
</div>
<div class="mob-login">
<?php 
if(!empty($session->get('user_firstname'))){
	     echo '<a href="'.base_url().'/logout" class="text-danger">Logout</a>';
}else{
    echo '<a href="'.base_url().'/useraccount/login"><i class="fas fa-user-circle"></i> Login/Register</a></li>';
}
?>
</div>
</div>
</a>
<div class="inline">
<div>
<div>
<a target="_self" href="<?php echo base_url();?>/useraccount/orderhistory">
<label th-icon="" class="box"></label>
<div class="R11_42">Order History</div>
</a>
</div>
</div><div>
<div>
<a target="_self" href="<?php echo base_url();?>/useraccount/track-order">
<label th-icon="" class="track-order"></label>
<div class="R11_42">Track Order</div>
</a>
</div>
</div><div>
<div>
<a target="_self" href="<?php echo base_url();?>/useraccount/profile">
<label th-icon="" class="cash-refund"></label>
<div class="R11_42">Refund</div>
</a>
</div>
</div><div>
<div>
<a target="_self" href="<?php echo base_url();?>/useraccount/profile">
<label th-icon="" class="support-icon"></label>
<div class="R11_42">Support</div>
</a>
</div>
</div>
</div>
        
<div class="container menuitems">
<div class="menu-heading"><strong>Shop by Category</strong></div>

<nav class="navbar navbar-default">
        <div class="container p-0">

          <div id="navbar" class="">
            <ul id="menu-main" class="nav navbar-nav navbar-right primary-nav menu">

			<li id="menu-item-1427" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home menu-item-1427"><a href="https://www.myfirstoys.com"><span>Home<span class="menu-item_plus"></span></span></a></li>

			<li id="serv" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">All Toys</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/actions-and-games-toys"><span>Actions And Games Toys<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/soft-toys"><span>Sport And Games Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/soft-toys"><span>Soft Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/puzzles-toys"><span>Puzzles Toys<span class="menu-item_plus"></span></span></a>
             </li>     
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/backyard-play-toys"><span>Backyard Play Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/doll-and-doll-house-toys"><span>Doll And Doll House Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/bath-toys"><span>Bath Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/learning-and-educational-toys"><span>Learning And Educational Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/kitchen-set-toys"><span>Kitchen Set Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/swing-and-ride-toys"><span>Swing And Ride Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/play-dough-sand-and-moulds"><span>Play Dough, Sand & Moulds<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/musical-toys"><span>Musical Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/gadgets-toys"><span>Gadgets Toys<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv1" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Popular Toys</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/actions-and-games-toys"><span>Dacing Cactus Toy<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/soft-toys"><span>Hoover Football Indoor Soccer<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/soft-toys"><span>Plush Baby Toy With Lights Music<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/puzzles-toys"><span>Engineering Automobile Construction Car Toys Set<span class="menu-item_plus"></span></span></a>
             </li>     
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/backyard-play-toys"><span>Walkie Talkie Toys For Kids<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/doll-and-doll-house-toys"><span>Bot Dancing Robot Toy<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/bath-toys"><span>Airplane Launcher Gun Toy<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/learning-and-educational-toys"><span>Roll Swirling Tower For Baby Toy<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/kitchen-set-toys"><span>Unicorn Teddy Bear Plush Soft Toy<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/swing-and-ride-toys"><span>Intelligent Talking Tom Cat Toy<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/play-dough-sand-and-moulds"><span>Dream Palace Doll House<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/musical-toys"><span>Octopus Sitting Plush Soft Toy<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv2" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Toys & Games</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/action-games-and-toys"><span>Action Games & Toys<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/construction-and-building-toys"><span>Construction & Building Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="#"><span>Infant & Pre-School Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="#"><span>Music<span class="menu-item_plus"></span></span></a>
             </li>     
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/backyard-play-toys"><span>Games & Puzzles<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="#"><span>Collectibles<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="#"><span>Role & Pretend Play Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="#"><span>Soft Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="#"><span>Vehicles & Tracksets<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/impulse-toys"><span>Impulse Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="#"><span>S.T.E.A.M.<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/activity-kits-and-toys"><span>Activity Kits & Toys<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/dolls-and-playsets"><span>Dolls & Playsets<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv3" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Ride-Ons & Cycles</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/ride-ons"><span>Ride Ons<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/scooters"><span>Scooters<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/cycles-and-tricycles"><span>Cycles & Tricycles<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv4" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Sports & Outdoor </a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/outdoor-sports"><span>Outdoor Sports<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/indoor-sports"><span>Indoor Sports<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/play-structures"><span>Play Structures<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv5" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Baby Gear & Utility</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/baby-gear"><span>Baby Gear<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/baby-utility"><span>Baby Utility<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv6" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">School & Travel</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/travel"><span>Travel<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/school-supplies"><span>School Supplies<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/stationery"><span>Stationery<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/outdoor-leisure"><span>Outdoor Leisure<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv7" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Gadgets</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/audio"><span>Audio<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/security"><span>Security<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/cameras"><span>Cameras<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/mobile-and-tablets"><span>Mobile & Tablets<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/laptops-and-printers"><span>Laptops & Printers<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/accessories"><span>Accessories<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/batteries"><span>Batteries<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
             <li id="serv8" class="dropdown menu-item menu-item-type-custom menu-item-object-custom current-menu-ancestor current-menu-parent menu-item-has-children menu-item-2780">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Nursery Rhymes</a>
			<ul class="dropdown-menu sub-menu menu-sub-content d-sub-menu">	       
            <div class="col-12 dcolarea">
            <li class="colbrtop menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/baby-and-toodles-books"><span>Baby & Toodles Books<span class="menu-item_plus"></span></span></a>
            </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/mother-and-baby-books"><span>Mother And Baby Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/learning-and-educational-books"><span>Learning And Educational Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/alphabetical-books"><span>Alphabetical Books<span class="menu-item_plus"></span></span></a>
             </li>     
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/toodles-poem-books"><span>Toodles Poem Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/good-night-story-books"><span>Good Night Story Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/hindi-warnmala-books"><span>Hindi WarnMala Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/colouring-books"><span>Colouring Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/sticker-and-picture-books"><span>Sticker And Picture Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/activity-books"><span>Activity Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/story-books"><span>Story Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/hindi-poem-books"><span>Hindi Poem Books<span class="menu-item_plus"></span></span></a>
             </li>
             <li class="menu-item menu-item-type-custom menu-item-object-custom current-menu-parent menu-item-has-children menu-item-2780"><a href="https://www.myfirstoys.com/products/counting-number-books"><span>Counting Number Books<span class="menu-item_plus"></span></span></a>
             </li>
             </div>
             </ul>
             </li>
             
            
</ul>
            
          </div><!--/.nav-collapse -->
        </div><!--/.container-fluid -->
      </nav>

<!--<div class="spacer_box"><p>This is a spacer box.</p></div>-->
</div>
</div>
</div>
<!--<div class="col-1"><img src="<?php echo base_url();?>/assets/imgs/icon_shop_for_all.png" alt="shop" class="shop-for"></div>
<div class="col-6">
<div class="current-shop-for B12_42 header-txt">
<strong>Shop for</strong> <label data-icon-font="l" class="shoparrow"></label><br>
<small>All</small>
</div>
</div>-->
<div class="col-2 profile-img2">
<?php 
if(!empty($session->get('user_profile_pic'))){
	echo '<img src="'.base_url().'/uploads/users/customer/'.$session->get('user_profile_pic').'" alt="user profile">';
}else{
	echo '<img src="'.base_url().'/assets/imgs/default-user-icon.png" alt="user profile">';
}?>
</div>
<div class="col-5 mob-login-out">
<?php 
if(!empty($session->get('user_firstname'))){
	     echo '<a href="'.base_url().'/useraccount/profile">
		   <strong>Hi </strong>'.substr($session->get('user_firstname'),0,6).'! 
		   </a>';
}else{
    echo '<a href="'.base_url().'/useraccount/login">Login/Register</a></li>';
}
?>
</div>
<div class="col-1 px-0"><a href="javascript:void(0);" class="header-txt top-icons"><label th-icon="" data-icon-font=""></label></a></div>
<div class="col-1 px-2"><a href="javascript:void(0)" th-icon="" class="header-txt top-icons"><label th-icon="" data-icon-font=""></label></a></div>
<div class="col-1 position-relative">
<div class="cart-items">0</div>
<a href="javascript:void(0)" th-icon="" data-icon-font="P" class="header-txt top-icons"></a>
</div>
</div>
</div>
</div>

<!--<div class="tatloc_head">
<label data-icon-font="" class="tatloc_icon"></label>
<label class="M13_42 tatloc_txt">Delivery to</label>
<label class="M13_42 tatloc_txt"> - 110008</label>
<span th-icon="" data-icon-font="o" class="downarrow"></span>
</div>-->


<!-- home contents start -->

<!--
<div class="top-offer-sec"><img src="<?/*php echo base_url();*/?>/assets/imgs/join-offers.jpg" alt="offers" width="100%"></div>-->






<!-- home contents end -->


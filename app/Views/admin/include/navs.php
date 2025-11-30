
<aside class="main-sidebar sidebar-light-primary elevation-4">
<!-- Brand Logo -->
<a href="<?php echo base_url();?>/admin/dashboard" class="brand-link text-center">
<img src="<?php echo base_url();?>/assets/imgs/mft_logo_new.png" alt="Myfirstoys" class="" style="opacity: 1">
<span class="brand-text font-weight-light"></span>
</a>

<!-- Sidebar -->
<div class="sidebar">
<!-- Sidebar user panel (optional) -->
<div class="user-panel mt-3 pb-3 mb-3 d-flex">
<div class="image">
<?php 
if(!empty($session->get('user_profile_pic'))){
echo '<img src="'.base_url().'/uploads/users/admin/'.$session->get('user_profile_pic').'" style="width:30px; height:30px;" class="img-circle elevation-2" alt="'.$session->get('user_firstname').'">';
}else{
echo '<img src="'.base_url().'/assets/imgs/default-user.jpg" class="img-circle elevation-2" alt="'.$session->get('user_firstname').'">';
}?>
</div>
<div class="info">
<a href="<?php echo base_url();?>/admin/profile-settings" class="d-block" title="change profile settings">Hi <?php echo $session->get('user_firstname');?>!</a>
</div>
</div>

<!-- SidebarSearch Form -->

<!-- Sidebar Menu -->
<nav class="mt-2">
<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/dashboard" class="nav-link"><i class="nav-icon fas fa-th"></i> <p>Dashboard</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/menus?pm=menus&cm=menus" class="nav-link <?php if($activechild=='menus'){echo 'active';}?>"><i class="nav-icon fas fa-bars"></i> <p>Menus</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/homepage-settings?pm=homesettings&cm=homesettings" class="nav-link <?php if($activechild=='homesettings'){echo 'active';}?>"><i class="nav-icon far fa-file-alt"></i> <p>Homepage Settings</p></a>
</li>

<li class="nav-item <?php if($activeparent=='products'){echo 'menu-is-opening menu-open';}?>">
<a href="javascript:void();" class="nav-link"><i class="nav-icon fas fa-copy"></i> <p>Products<i class="fas fa-angle-left right"></i></p></a>

<ul class="nav nav-treeview">
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/product-category?pm=products&cm=category" class="nav-link <?php if($activechild=='category'){echo 'active';}?>"><i class="fas fa-angle-right"></i> <p>Product Category</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/product-brand?pm=products&cm=brand" class="nav-link <?php if($activechild=='brand'){echo 'active';}?>"><i class="fas fa-angle-right"></i> <p>Product Brand</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/brand-stores?pm=products&cm=brand-stores" class="nav-link <?php if($activechild=='brand-stores'){echo 'active';}?>"><i class="fas fa-angle-right"></i> <p>Brand Stores</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/product?pm=products&cm=addproduct" class="nav-link <?php if($activechild=='addproduct'){echo 'active';}?>"><i class="fas fa-angle-right"></i> <p>Add Product</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/product?pm=products&cm=editproduct&action=list" class="nav-link <?php if($activechild=='editproduct'){echo 'active';}?>"><i class="fas fa-angle-right"></i> <p>Edit Product</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/product?pm=products&cm=productinventory&action=list" class="nav-link <?php if($activechild=='productinventory'){echo 'active';}?>"><i class="fas fa-angle-right"></i> <p>Product Inventory</p></a>
</li>


</ul>
</li>


<li class="nav-item <?php if($activeparent=='users'){echo 'menu-is-opening menu-open';}?>">
<a href="javascript:void();" class="nav-link"><i class="nav-icon fas fa-users"></i> <p>Users <i class="right fas fa-angle-left"></i></p></a>

<ul class="nav nav-treeview">
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/admins?pm=users" class="nav-link"><i class="fas fa-angle-right"></i> <p>Admins</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/customers?pm=users" class="nav-link"><i class="fas fa-angle-right"></i> <p>Customers</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/vendor?pm=users" class="nav-link"><i class="fas fa-angle-right"></i> <p>Vendors</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/guests?pm=users" class="nav-link"><i class="fas fa-angle-right"></i> <p>Guests</p></a>
</li>
</ul>
</li>

<li class="nav-item <?php if($activeparent=='sales'){echo 'menu-is-opening menu-open';}?>">
<a href="javascript:void();" class="nav-link"><i class="nav-icon fas fa-rupee-sign"></i> <p>Sales<i class="fas fa-angle-left right"></i></p></a>

<ul class="nav nav-treeview">
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/new-orders?pm=sales" class="nav-link"><i class="fas fa-angle-right"></i> <p>New Orders</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/cancelled-orders?pm=sales" class="nav-link"><i class="fas fa-angle-right"></i> <p>Cancelled Orders</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/return-orders?pm=sales" class="nav-link"><i class="fas fa-angle-right"></i> <p>Return Orders</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/delivered-orders?pm=sales" class="nav-link"><i class="fas fa-angle-right"></i> <p>Delivered Orders</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/archive-orders?pm=sales" class="nav-link"><i class="fas fa-angle-right"></i> <p>Archive Orders</p></a>
</li>
</ul>
</li>

<li class="nav-item <?php if($activeparent=='pages'){echo 'menu-is-opening menu-open';}?>">
<a href="javascript:void();" class="nav-link"><i class="nav-icon fas fa-edit"></i> <p>Pages <i class="fas fa-angle-left right"></i></p></a>

<ul class="nav nav-treeview">
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/pages?pm=pages&action=list&listtype=page" class="nav-link"><i class="fas fa-angle-right"></i> <p>Pages</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/pages?pm=pages&action=list&listtype=post" class="nav-link"><i class="fas fa-angle-right"></i> <p>Posts</p></a>
</li>
</ul>
</li>


<li class="nav-item <?php if($activeparent=='ecommerce'){echo 'menu-is-opening menu-open';}?>">
<a href="javascript:void();" class="nav-link"><i class="fas fa-store"></i> <p>Ecommerce <i class="fas fa-angle-left right"></i></p></a>

<ul class="nav nav-treeview">
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/discount" class="nav-link"><i class="fas fa-angle-right"></i> <p>Discount Mailer</p></a>
</li>
<li class="nav-item">
<a href="<?php echo base_url();?>/admin/new-review" class="nav-link"><i class="fas fa-angle-right"></i> <p>Product Review</p></a>
</li>
</ul>
</li>


<li class="nav-item">
<a href="<?php echo base_url();?>/admin/banner-sliders?pm=banners&cm=banners&action=add-banner" class="nav-link <?php if($activechild=='banners'){echo 'active';}?>"><i class="nav-icon fas fa-images"></i> <p>Banner Sliders</p></a>
</li>


<li class="nav-item">
<a href="<?php echo base_url();?>/admin/settings?pm=settings&cm=settings" class="nav-link <?php if($activechild=='settings'){echo 'active';}?>"><i class="nav-icon fas fa-cogs"></i> <p>Settings</p></a>
</li>

<li class="nav-item">
<a href="<?php echo base_url();?>/admin/reports" class="nav-link"><i class="nav-icon far fa-file-alt"></i> <p>Reports</p></a>
</li>          

</ul>
</nav>
<!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->
</aside>
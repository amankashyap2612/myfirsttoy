<!-- ---------- home slider ---------------------- -->
<!--<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
<div class="carousel-inner">
<div class="carousel-item active">
<img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_11.jpg" alt="My Firstoys"></div>
</div>
<div class="carousel-item">
<img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_22.jpg" alt="My Firstoys"></div>
</div>

<?/*php
if($bnrs){
$banners = explode(',',$bnrs['block_content']);
$i = 0;
foreach($banners as $banner):
$i++;
if($i == 1){$Active='active';}else{$Active='';}
echo '<div class="carousel-item '.$Active.'">
<img class="d-block w-100" src="'.base_url().'/uploads/home/'.$banner.'" alt="myfirstoys">
</div>';
endforeach;
}else{
echo '<div class="carousel-item active"><img class="d-block w-100" src="'.base_url().'/uploads/banners/banner-1.png" alt="My Firstoys"></div>';
}
*/?></div>
<a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
<span class="carousel-control-prev-icon" aria-hidden="true"></span>
<span class="sr-only">Previous</span>
</a>
<a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
<span class="carousel-control-next-icon" aria-hidden="true"></span>
<span class="sr-only">Next</span>
</a>
</div>-->

        <div class="col-lg-12 testi-col p-0">
          <div class="testimonial_box">
                            <div class="testimonial_container">                
                                <div class="layer_content">
                                    <div class="testimonial_owlCarousel owl-carousel">
                                        <!--<div class="testimonials" style="background: #e8f5fe;"> 
                                             <img class="d-block bnmar" style="height:398px;" src="<?=base_url();?>/uploads/banners/TImeline_Banner_of_MyFirsToys_11zon.webp" alt="My Firstoys">
                                        </div>-->
                                        <div class="testimonials" style="background: #e8f5fe;"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_1.webp" alt="My Firstoys">
                                        </div>                     
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_2.webp" alt="My Firstoys">
                                        </div> 
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_3.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_4.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_5.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_6.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_7.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_8.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_9.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_10.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_11.webp" alt="My Firstoys">
                                        </div>
                                        <div class="testimonials"> 
                                             <img class="d-block bnmar" src="<?=base_url();?>/uploads/banners/banner_12.webp" alt="My Firstoys">
                                        </div>                     
                                    </div>
                                 </div>
                             </div>
            </div>
         </div>
<!-- ---------- home slider ---------------------- -->

<?php // **** PREMIUM BOUTIQUES **** // ?>

<div class="section-category-block">
<div class="containers" style="max-width: 1280px !important;padding:0;">
    <div class="row">
        <div class="col-md-12 px-0">        
        
            <div class="my-4 premium-boutiques">
            <?php $boutiques = json_decode( $sec_one['block_content'],true );?>

                <h2 class="text-uppercase"><?=$boutiques[0]['block_heading']?></h2>
             </div>
          </div>
     </div>
             
              
                <?/*=$boutiqueItems;*/?>
                <div class="row">
                  <div class="col-md-4 p-0">
                     <?= $brpro;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro2;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro3;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro4;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro5;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro6;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro7;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro8;?>
                  </div>
                  <div class="col-md-4 p-0">
                     <?= $brpro9;?>
                  </div>
                </div>

            
            <div style="clear:both"></div>
            
            <div class="row">
            <div class="col-md-6 p-0"><a href="<?=$boutiques[0]['button_one_url']?>" class="btn bg-white p-4 btn-block text-dark box-shadow border-btn btn-view-all"><?=$boutiques[0]['button_one_title']?> <i class="fas fa-long-arrow-alt-right"></i></a></div>
            <div class="col-md-6 p-0"><a href="<?=$boutiques[0]['button_two_url']?>" style="" class="btn bg-white p-4 btn-block text-dark box-shadow border-btn btn-view-all"><?=$boutiques[0]['button_two_title']?> <i class="fas fa-long-arrow-alt-right"></i></a></div>
            </div>  
            

</div>
</div>

<?php // **** PREMIUM BOUTIQUES END **** // ?>


<?php // **** SEASON BLOCK **** // ?>
<div class="season-block">
    <div class="containers" style="max-width: 1280px !important;">
    <div class="row">
    <div class="col-md-12 p-0 position-relative mb-4">
    <a href="<?=$boutiques[0]['button_url']?>" class="season-button"><?=$boutiques[0]['button_title'];?></a>
    <a href="https://www.myfirstoys.com/products">
    <?php if(!empty($boutiques[0]['seasonBannerOne'])){?>
    <img src="<?php echo base_url();?>/uploads/home/<?=$boutiques[0]['seasonBannerOne']?>" class="img-fluid" style="display:none;" alt="<?=$boutiques[0]['button_title'];?>">
    <?php };?>
    <img src="<?php echo base_url();?>/uploads/home/banner_new.webp" class="img-fluid" alt="<?=$boutiques[0]['button_title'];?>">
    </a>
    </div>
    </div>
    </div>
</div>

<?php // **** Brands Section **** // ?>

<div class="season-block disnone">
    <div class="containers" style="max-width: 1280px !important;background: #fff;">
    <div class="row" style="padding-bottom: 10px;">
	<div class="col-md-12">
    <img src="<?php echo base_url();?>/uploads/brandlogo/brand-head.jpg" class="img-fluid" alt="">
    </div>
    <div class="col-md-12 px-0 position-relative d-flex myflxarea">
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Barbie">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Barbie.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Workshop">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Build-A-Bear.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Disney">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Disne.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Fisherprice">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Fisher-Price.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Funskool">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Funskool.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Hasbro">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Hasbro.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Hasbrogaming">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Hasbro-Gaming.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Hotwheels">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Hot-Wheels.png" class="img-fluid" alt="">
    </a>
    </div>
    </div>
    
    <div class="col-md-12 px-0 position-relative d-flex myflxarea">

    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Leapfrog">
    <img src="<?php echo base_url();?>/uploads/brandlogo/LeapFrog.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Lego">
    <img src="<?php echo base_url();?>/uploads/brandlogo/LEGO.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Mattel">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Mattel.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Mga">
    <img src="<?php echo base_url();?>/uploads/brandlogo/MGA-Entertainment.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Nerf">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Nerf.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Nintendo">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Nintendo.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Playdoh">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Play-Doh.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Playmobil">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Playmobil.png" class="img-fluid" alt="">
    </a>
    </div>
    </div>
    
    <div class="col-md-12 px-0 position-relative d-flex myflxarea">
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Playskool">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Playskool.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Vtech">
    <img src="<?php echo base_url();?>/uploads/brandlogo/VTech.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Americangirl">
    <img src="<?php echo base_url();?>/uploads/brandlogo/American-Girl.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Babyeinstein">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Baby-Einstein.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Crayola">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Crayola.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Pawpatrol">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Paw-Patrol.png" class="img-fluid" alt="">
    </a>
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Schleich">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Schleich.png" class="img-fluid" alt="">
    <a href="<?php echo base_url();?>/products?brand=Funskool">
    </div>
    <div class="brandiv">
    <a href="<?php echo base_url();?>/products?brand=Tonka">
    <img src="<?php echo base_url();?>/uploads/brandlogo/Tonka.png" class="img-fluid" alt="">
    </a>
    </div>
    </div>
    
    
    </div>
    </div>
</div>


<?php $blkTwo = json_decode( $sec_two['block_content'],true );?>
<div class="season-block">
<div class="containers" style="max-width: 1280px !important;">
    <div class="row">
    <div class="col-md-12 px-0 bg-white">
    
    <div class="row">
    <div class="col-md-12">
    <div class=" text-center mt-5 mb-3 heads-bgs">
    <h2 class="home-headings"><?=$blkTwo[0]['age_title']?></h2>
    <h3 class="home-sub-headings"><?=$blkTwo[0]['age_sub_title']?></h3>
    </div>
    </div>
    
    <div class="col-md-12 mb-4">
    <div class="block-bgs">
    <div style="clear:both"></div>
    <div class="col-md-2 col-6 age-blocks"><a href="https://www.myfirstoys.com/products?age=0-18%20Months">0-18<br><span>Months</span></a></div>
    <div class="col-md-2 col-6 age-blocks"><a href="https://www.myfirstoys.com/products?age=18-36%20Months">18-36<br><span>Months</span></a></div>
    <div class="col-md-2 col-6 age-blocks"><a href="https://www.myfirstoys.com/products?age=3-5%20Years">3-5<br><span>Years</span></a></div>
    <div class="col-md-2 col-6 age-blocks"><a href="https://www.myfirstoys.com/products?age=5-7%20Years">5-7<br><span>Years</span></a></div>
    <div class="col-md-2 col-6 age-blocks"><a href="https://www.myfirstoys.com/products?age=7-9%20Years">7-9<br><span>Years</span></a></div>
    <div class="col-md-2 col-6 age-blocks"><a href="https://www.myfirstoys.com/products?age=9-12%20Years">9-12<br><span>Years</span></a></div>
    
    <div style="clear:both"></div>
    </div>
    </div>    
    </div>
    
    
    <div class="row">
    <div class="col-md-12">
    <div class=" text-center mt-3 mb-3 heads-bgs">
    <h2 class="home-headings"><?=$blkTwo[0]['season_assentials_title']?></h2>
    <h3 class="home-sub-headings"><?=$blkTwo[0]['season_assentials_sub_title']?></h3>
    </div>
    </div>
    </div>    
    
    <div class="">
    <div class="col-md-11 mx-auto">
    <div class="product-list">
    
    <?= $infant;?>

    </div>
    </div>
    </div>       
    
    </div>
    </div>
</div>

<div class="season-block">
<div class="containers bg-white" style="max-width: 1280px !important;">
    <div class="row">
    <div class="col-md-12 px-0 py-3">    
    
    <?php $blkFour = json_decode( $sec_four['block_content'],true );?>
    <div class="row">
    <div class="col-md-12">
    <div class=" text-center mt-5 mb-3 heads-bgs">
    <h2 class="home-headings">Baby Essentials</h2>
    <h3 class="home-sub-headings">Baby & Toddler Toys</h3>
    </div>
    </div>
    </div>
    <div class="">
    <div class="col-md-12 mx-auto mt-4 p-0">
    
	<?= $activity;?>
    
    </div>
    </div>    
    
    
    </div>
    </div>
    </div>
</div>


<div class="season-block">
<div class="containers" style="max-width: 1280px !important;">
    <div class="row">
    <div class="col-md-12 px-0 bg-white py-3">
    
    
    <?php $blkFive = json_decode( $sec_five['block_content'],true );?>
    <div class="row">
    <div class="col-md-12">
    <div class=" text-center mt-5 mb-3 heads-bgs">
    <h2 class="home-headings"><?=$blkFive[0]['assentials_title']?></h2>
    <h3 class="home-sub-headings">Finding Gorgeous Durable Products</h3>
    </div>
    </div>
    </div>
    <div class="">
    <div class="col-md-12 mx-auto">
    <div class="product-list product-list-1">
	<?= $acc;?>
    </div>
    </div>
    </div>    
    
    
    </div>
    </div>
    </div>
</div>


<div class="containers" style="max-width: 1280px !important;display:none;">
<div class="row">
<div class="col-md-12 bg-white py-3 text-center">
<div class="heads-bgs-strip mb-3">
<div class="home-headings text-center"><h2>Shop by Brands</h2></div>
</div>
<ul class="brand-lists">
<?=$shopbybrands;?> 
</ul>
</div>
</div>
</div>


<?php $blkSeven = json_decode( $sec_seven['block_content'],true );?>
<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkSeven[0]['dailyCarebanner']?>" width="100%"></a>
<h2 class="home-headings pt-3"><?=$blkSeven[0]['block_one_title']?></h2>
</div>
<div class="col-md-12 bg-white pt-3 text-center px-4">
<div class="row product-list px-1">
<?= $doll;?>
</div>
</div>



<?php $blkEight = json_decode( $sec_eight['block_content'],true );?>
<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkEight[0]['FeedingBanner']?>" width="100%"></a>
<h2 class="pt-3 text-dark home-headings"><a href="<?=$blkEight[0]['bnrUrl']?>" class="text-dark">Construction & Building Toys</a></h2>
</div>

<div class="col-md-12 bg-white pt-4 text-center px-4">
<div class="row product-list px-1">
<?= $cons;?>
</div>
</div>

</div>
</div>



<?php $blkTen = json_decode( $sec_ten['block_content'],true );?>
<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkTen[0]['toysBanner']?>" width="100%"></a>
</div>

<div class="col-md-12 bg-white pt-4 text-center px-4">
<div class="row product-list px-1">
<?= $play;?>
</div>
</div>

</div>
</div>




<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pb-4 px-4">
<div class="bg-brd-store py-3 text-center">
<div style="clear:both"></div>
<div class="home-headings text-center"><h2>Brand Store</h2></div>
<ul class="brand-lists">
<?=$brandstore;?> 
</ul>
<div style="clear:both"></div>
</div>
</div>
</div>
</div>



<?php $blkEleven = json_decode( $sec_eleven['block_content'],true );?>
<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<h2 class="home-headings pt-3">Baby Utility</h2>
</div>

<div class="col-md-12 bg-white pt-4 text-center px-4">
<div class="row product-list px-1">
<?= $util;?>
</div>
</div>

</div>
</div>



<?php $blkTwelve = json_decode( $sec_twelve['block_content'],true );?>
<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkTwelve[0]['libraryBanner']?>" class="img-fluid" width="100%" height="250"></a>
</div>

<div class="col-md-12 bg-white pt-3 text-center">   
<h2 class="home-headings pt-3">Baby Story Books</h2>
</div>
<div class="col-md-12 bg-white pt-4 text-center px-4">
<div class="row product-list px-1">
<?= $story;?>
</div>
</div>

</div>
</div>



<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white px-4">

<div class="bg-authors pt-3 pb-2">
<div class="home-headings text-capitalize text-center"><h2>Authors</h2></div>
<div style="clear:both"></div>
<div class="author-lists">
<ul>
<?php
$blkAuthors = json_decode( $sec_authors['block_content'],true);

if($blkAuthors){
$i = 0;
foreach($blkAuthors as $rows):
$i++;

echo '<li class="author-list"><a href="'.$rows['authUrl'].'" class="text-dark">'.$rows['authors'].'</a></li>';

endforeach;
};
?>
</ul> 
</div>
<div style="clear:both"></div>
</div>

</div>
</div>
</div>



<div class="containers" style="max-width: 1280px !important;">
<div class="row bg-white px-3">

<?php $blkThirteen = json_decode( $sec_thirteen['block_content'],true );?>
<div class="col-md-6 py-3">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkThirteen[0]['bnrsport']?>" width="100%"></a>
</div>

<div class="col-md-12 bg-white pt-0 text-center">
<div class="block-heading"><h4>School Supplies</h4></div>
<div style="padding:15px; background-color:#ececec96">
<div class="row product-list px-1">
<?= $bag;?>
</div>
</div>
</div>

</div>
</div>

<?php $blkForteen = json_decode( $sec_forteen['block_content'],true );?>
<div class="col-md-6 py-3">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkForteen[0]['bnrgadget']?>" width="100%"></a>
</div>

<div class="col-md-12 bg-white pt-0 text-center">
<div class="block-heading"><h4>Baby Gear</h4></div>
<div style="padding:15px; background-color:#ececec96">
<div class="row product-list px-1">
<?= $gear;?>
</div>
</div>
</div>

</div>
</div>


</div>
</div>



<?php $blkFifteen = json_decode( $sec_fifteen['block_content'],true );?>
<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkFifteen[0]['nursaryBanner']?>" class="img-fluid" width="100%" height="250"></a>
</div>

<div class="col-md-12 bg-white pt-4 text-center px-4">
<div class="block-heading"><h4>Ride Ons</h4></div>
<div class="row product-list px-1">
<?= $ride;?>
</div>
</div>
</div>
</div>







<?php $blkEigthteen = json_decode( $sec_eigthteen['block_content'],true );?>
<div class="containers" style="max-width: 1280px !important;">
<div class="row">
<div class="col-md-12 bg-white pt-3 text-center">   
<a href="https://www.myfirstoys.com/products"><img src="<?=base_url();?>/uploads/home/<?=$blkEigthteen[0]['momsBanner']?>" class="img-fluid" width="100%" height="250"></a>
</div>

<div class="col-md-12 bg-white pt-4 text-center px-4">
<div class="row product-list px-1">

</div>

</div>
</div>
</div>



<?php $jsonObj = json_decode($frmNinteen['block_content'],true); ?>
<div class="containers my-3 pt-3" style="max-width: 1280px !important;">
    <div class="row">
    <div class="col-md-4 bg-white"><a href="#"><?php if(!empty($jsonObj[0]['bnrone'])){echo '<img src="'.base_url().'/uploads/home/'.$jsonObj[0]['bnrone'].'" class="img-fluid" width="100%" style="height:190px;">';}?></a></div>
    <div class="col-md-4 text-center"><a href="#"><?php if(!empty($jsonObj[0]['bnrtwo'])){echo '<img src="'.base_url().'/uploads/home/'.$jsonObj[0]['bnrtwo'].'" class="img-fluid" width="100%" style="height:190px;">';}?></a></div>
    <div class="col-md-4 bg-white text-right"><a href="#"><?php if(!empty($jsonObj[0]['bnrthree'])){echo '<img src="'.base_url().'/uploads/home/'.$jsonObj[0]['bnrthree'].'" class="img-fluid" width="100%" style="height:190px;">';}?></a></div>
    </div>
</div>

</div>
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

<div class="brand-wrapper mt-2">
<div class="tp-brands"></div>
  <div class="marquees">
  <ul class="marquees-content">
  <li class="marquee-item"><img src="<?=base_url();?>/assets/imgs/brandstrip.jpg" alt="brands" /></li>
  <li class="marquee-item"><img src="<?=base_url();?>/assets/imgs/brandstrip.jpg" alt="brands" /></li>
  </ul>
  </div>
</div>




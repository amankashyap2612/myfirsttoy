<?php 
if($pages):

// print func contents
if(!empty($pages['page_funcs'])){
	
	echo $pages['page_funcs'];
	
}

// breadcrums / page contents
echo '
<div class="containers my-2">
<div class="row">
<div class="col-md-12">
<nav aria-label="breadcrumb">
  <ol class="breadcrumb mb-0 px-0 bg-transparent">
    <li class="breadcrumb-item"><a href="'.base_url().'">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">'.$pages['page_title'].'</li>
  </ol>
</nav>
</div>';

echo '<div class="col-md-12"><h1 class="page-title">'.$pages['page_title'].'</h1></div>';

if(!empty($pages['page_slider'])){	
	echo '<div class="col-md-12 pt-2 pb-2">';
	
	if($sliders){
	
	  echo '<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
	  <div class="carousel-inner">';
	  
	  $i = 0;
	  foreach($sliders as $slide):
	  $i++;
	  
		if($i == 1){$active = 'active';}else{$active = '';}
		echo '<div class="carousel-item '.$active.'">';
		if(!empty($slide['slide_url'])){ echo '<a href="'.$slide['slide_url'].'" target="_blank">'; }
		  echo '<img class="d-block w-100" src="'.base_url().'/uploads/banners/'.$slide['slide_img_url'].'" alt="'.$slide['slide_title'].'">';
		if(!empty($slide['slide_url'])){ echo '</a>';}
		echo '</div>';
		
      endforeach;		
	  
	  echo '</div>
	  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
	  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
	  <span class="sr-only">Previous</span>
	  </a>
	  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
	  <span class="carousel-control-next-icon" aria-hidden="true"></span>
	  <span class="sr-only">Next</span>
	  </a>
	  </div>';
	  
	};
	
	
	echo '</div>';	
}


if(!empty($pages['page_feature_image'])){	
	echo '<div class="col-md-12 pt-2 pb-2"><img src="'.base_url().'/uploads/images/'.$pages['page_feature_image'].'" class="img-fluid" alt="'.$pages['page_title'].'"></div>';	
}

echo '<div class="col-md-12 pagecontents">

'.$pages['page_content'].'

</div>
</div>
</div>
';




endif;
?>
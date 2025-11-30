<?php $session = session();?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="<?=csrf_hash()?csrf_hash():'';?>">
<title><?php if(!empty($pages['page_meta_title'])){echo $pages['page_meta_title'];}else{echo $pages['page_title'];}?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" type="image/png" href="<?php echo base_url();?>/assets/imgs/favicon5.png"/>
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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;400;500;600;700&family=Roboto:wght@300&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link href="<?php echo base_url();?>/assets/css/app-main.css?v=<?php echo rand();?>" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/css/single-product.css?v=<?php echo rand();?>" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/css/fontt.css?v=<?php echo rand();?>" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/country-selector/dist/css/flags.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all"/>
<link href="<?php echo base_url();?>/assets/fontawesome/css/all.min.css" rel="stylesheet" type="text/css" media="all"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.1/assets/owl.carousel.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url();?>/assets/mdi/css/materialdesignicons.min.css" rel="stylesheet" type="text/css" media="all"/>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/float-panel.js"></script>

<script type="text/javascript" src="<?php echo base_url();?>/assets/js/jquery.min.js"></script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-PSRWQCLCLE"></script>


<script type="text/javascript" src="<?php echo base_url();?>/assets/js/popper.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/country-selector/dist/js/jquery.flagstrap.min.js"></script>

<script type="text/javascript">
var baseURL = '<?php echo base_url();?>';
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'G-PSRWQCLCLE');
</script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/js/app.js?v=<?php echo rand();?>"></script>
<script type="application/ld+json">
{
  "@context": "http://schema.org/",
  "@type": "Book",
  "name": "Home",
  "image": "",
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.8",
    "ratingCount": "12468"
  }
}
</script>
</head>
<body>
<div class="frontloader"><div></div></div>
<?php include('topblock.php'); ?>
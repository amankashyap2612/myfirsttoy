// JavaScript Document
$(document).ready(function($) {

$('.add-prod').click(function(e) {
    var curVal = $('.noofprod').text();
	if(curVal < 5){
	   $('.noofprod').text((parseInt(curVal) + 1));
	}
});
$('.minus-prod').click(function(e) {
    var curVal = $('.noofprod').text();
	if(curVal > 1){
	   $('.noofprod').text((parseInt(curVal) - 1));
	}
});	
	
$(document).on("click", "#down",function(){
  var scrollval = $('.child').height();
  var currentscrollval = $('#parent').scrollTop();  
  $('#parent').scrollTop(scrollval+currentscrollval);
});
$(document).on("click", "#up",function(){
  var scrollval =  $('.child').height();
   var currentscrollval = parseInt($('#parent').scrollTop());         
  $('#parent').scrollTop(currentscrollval-scrollval);
});

var baseImg = base_url+"/uploads/products/";
$('.childImages').hover(function(e) {
    $('.childImages').removeClass('activeThumb');
	var thumb = $(this).attr('thumbs');
	$(this).addClass('activeThumb');
	$('#fullImage').attr('src', baseImg+thumb);
	$('.viewer-box img').attr('src', baseImg+thumb);
	$('.firstSlide').attr('href', baseImg+thumb);
	$('.chocolat-img').attr('src', baseImg+thumb);
});
	
var fixmeTop = $('.prodPics').offset().top+200;
//alert(fixmeTop);
$(window).scroll(function() {
	var currentScroll = $(window).scrollTop();
//	alert(currentScroll);
    if (currentScroll >= fixmeTop) {
        $('.prodPics').css({ position: 'fixed', bottom: '0'});
    } else {
		$('.prodPics').css({position: 'static'});
    }
	$('.prodPics').toggleClass('absolute', currentScroll >= $('.comboTabs').offset().top - 800);
});

$('#carouselRelprod').carousel({
	//pause: true,
	//interval: false,
	loop: true,
	autoplay: true
});

 $('#carouselOtherprod').carousel({
	//pause: true,
	//interval: false,
	loop: true,
	autoplay: true
});	
	
 
});

$(function(){
  $("#MainView #fullImage").jqZoom({
    selectorWidth: 30,
    selectorHeight: 30,
    viewerWidth: 500,
    viewerHeight: 500
  });
})

$(function(){
  $('#MainView').Chocolat({
	  loop           : true,
	  fullWindow     : 'Contain',
	  overlayOpacity : 0.9
  });
});


   

jQuery('.other_owlCarousel').owlCarousel({
    loop:true,
    margin:10,
    dots:false,
    nav: true,
    navText: ["<img src='/assets/imgs/cr-arrow-left.png'>","<img src='/assets/imgs/cr-arrow-right.png'>"],
    autoplay:true,  
    autoplayHoverPause:true, 
    //smartSpeed: 1000, 
    //autoplayTimeout:7000,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:4
        }
    }
});






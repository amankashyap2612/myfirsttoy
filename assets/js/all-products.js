// all product page funcs
function sMimages(pid){
var baseImg = base_url+"/uploads/products/thumbnails/";
var myInterval;
$('#'+pid).mouseover(function() {
$('#'+pid).data('old-src', $('#'+pid).attr('src'));
var alt_src = $('#'+pid).data('alt-src').split(',');
var that = $('#'+pid);
var i=0;
myInterval = setInterval(function(){
	if(i==alt_src.length){
		i=0;
		that.attr("src", that.data('old-src'));
	}else{
		that.attr('src', baseImg+alt_src[i]);
		i++;
	}
},500);
})
.mouseout(function() {
clearInterval(myInterval);
$(this).attr('src', $('#'+pid).data('old-src'));
});
}


var currURI = window.location.pathname.split("/").pop();
if(currURI == 'products'){var catlist = '';}else{var catlist = currURI;}
$(document).ready(function(e) {

var fixmeTop = $('.filterpnl').offset().top+1000;
$(window).scroll(function() {
	var currentScroll = $(window).scrollTop();
    if (currentScroll >= fixmeTop) {
        $('.filterpnl').css({ position: 'fixed', bottom: '0'});
    } else {
		$('.filterpnl').css({position: 'static'});
    }
	$('.filterpnl').toggleClass('absolute', currentScroll >= $('.footer-blf').offset().top - 1000);
});
	
var filters = '';
discounts = $('input[type="checkbox"][name="discounts"]:checked').map(function() { return this.value; }).get();
prices = $('input[type="checkbox"][name="prices"]:checked').map(function() { return this.value; }).get();
ages = $('input[type="checkbox"][name="ages"]:checked').map(function() { return this.value; }).get();
gender = $('input[type="checkbox"][name="gender"]:checked').map(function() { return this.value; }).get();  
colors = $('input[type="checkbox"][name="colors"]:checked').map(function() { return this.value; }).get();
premium = $('input[type="checkbox"][name="premium"]:checked').map(function() { return this.value; }).get();
exclude = $('input[type="checkbox"][name="exclude"]:checked').map(function() { return this.value; }).get();  
brands = $('input[type="checkbox"][name="fbrands"]:checked').map(function() { return this.value; }).get();  
filters = '&brands='+brands+'&discounts='+discounts+'&prices='+prices+'&ages='+ages+'&gender='+gender+'&colors='+colors+'&premium='+premium+'&exclude='+exclude+'&catlist='+catlist;
  	
$(".filters").click(function(e) {
	
  discounts = $('input[type="checkbox"][name="discounts"]:checked').map(function() { return this.value; }).get();
  prices = $('input[type="checkbox"][name="prices"]:checked').map(function() { return this.value; }).get();
  ages = $('input[type="checkbox"][name="ages"]:checked').map(function() { return this.value; }).get();
  gender = $('input[type="checkbox"][name="gender"]:checked').map(function() { return this.value; }).get();  
  colors = $('input[type="checkbox"][name="colors"]:checked').map(function() { return this.value; }).get();
  premium = $('input[type="checkbox"][name="premium"]:checked').map(function() { return this.value; }).get();
  exclude = $('input[type="checkbox"][name="exclude"]:checked').map(function() { return this.value; }).get();  
  brands = $('input[type="checkbox"][name="fbrands"]:checked').map(function() { return this.value; }).get();  
  filters = '&brands='+brands+'&discounts='+discounts+'&prices='+prices+'&ages='+ages+'&gender='+gender+'&colors='+colors+'&premium='+premium+'&exclude='+exclude+'&catlist='+catlist;
  
  $('#productList').html('').show('slow');
  $("html, body").animate({ scrollTop: 0 }, "slow");
  load_more(1,filters);
  //console.log(filters);  
  
});

load_more(1,filters);  

});

var SITEURL = base_url;
var page = 1;
var isDataLoading = true;
var isLoading = false;
var filters = '';
$(window).scroll(function () {
	if ($(window).scrollTop() + $(window).height() >= $(document).height() - 2000) {
		if (isLoading == false) {
			isLoading = true;
			page++;
			if (isDataLoading) {
				load_more(page);
			}
		}
	}
});

function load_more(page) {
	$('.product-loader').show();
	var currURI = window.location.pathname.split("/").pop();
    if(currURI == 'products'){var catlist = '';}else{var catlist = currURI;}	
	discounts = $('input[type="checkbox"][name="discounts"]:checked').map(function() { return this.value; }).get();
	prices = $('input[type="checkbox"][name="prices"]:checked').map(function() { return this.value; }).get();
	ages = $('input[type="checkbox"][name="ages"]:checked').map(function() { return this.value; }).get();
	gender = $('input[type="checkbox"][name="gender"]:checked').map(function() { return this.value; }).get();  
	colors = $('input[type="checkbox"][name="colors"]:checked').map(function() { return this.value; }).get();
	premium = $('input[type="checkbox"][name="premium"]:checked').map(function() { return this.value; }).get();
	exclude = $('input[type="checkbox"][name="exclude"]:checked').map(function() { return this.value; }).get();  
	brands = $('input[type="checkbox"][name="fbrands"]:checked').map(function() { return this.value; }).get();  
	filters = '&brands='+brands+'&discounts='+discounts+'&prices='+prices+'&ages='+ages+'&gender='+gender+'&colors='+colors+'&premium='+premium+'&exclude='+exclude+'&catlist='+catlist;	
	$.ajax({
		url: SITEURL+"/moreProducts/loadmoreproducts?page=" + page + filters,
		type: "GET",
		dataType: "html",
	}).done(function (data) {
		$('.product-loader').hide();
		isLoading = false;
		if (data.length == 0) {
			isDataLoading = false;			
			return;
		}
		if ((data.trim()).length > 0) {
		    $('#productList').append(data).show('slow');
		}else{
			$('#noproductList').html("<div class='no-more-prod'>No more products</div>").show('slow');
			console.log('no more data');
		}
		console.log(data.length);
		
	}).fail(function (jqXHR, ajaxOptions, thrownError) {
		console.log('No response');
		$('.product-loader').hide();
	});
}
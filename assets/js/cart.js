// JavaScript Document
$(document).ready(function(e) {

  $('#gift_recipient_name').keyup(function(e) { $(this).removeClass('missing-field');});
  $('#geft_sender_name').keyup(function(e) { $(this).removeClass('missing-field');});
  $('#gift_message').keyup(function(e) { $(this).removeClass('missing-field');});

});

function closeCartpopup(){
	$('.quaList').fadeOut();
}

function changeQuantity(pid,qty){	
	var cqty5='', cqty4='', cqty3='', cqty2='', cqty1='';
	if(qty == 1){ cqty1 = '<i class="mdi mdi-check cselected"></i>';}
	if(qty == 2){ cqty2 = '<i class="mdi mdi-check cselected"></i>';}
	if(qty == 3){ cqty3 = '<i class="mdi mdi-check cselected"></i>';}
	if(qty == 4){ cqty4 = '<i class="mdi mdi-check cselected"></i>';}
	if(qty == 5){ cqty5 = '<i class="mdi mdi-check cselected"></i>';}
	var QtyList = '';
	$('.quaList').show();
	 QtyList += '<ul><li onClick="changeProductQuantity('+pid+',1)">1 '+cqty1+'</li>';
	 QtyList += '<li onClick="changeProductQuantity('+pid+',2)">2 '+cqty2+'</li>';
	 QtyList += '<li onClick="changeProductQuantity('+pid+',3)">3 '+cqty3+'</li>';
	 QtyList += '<li onClick="changeProductQuantity('+pid+',4)">4 '+cqty4+'</li>';
	 QtyList += '<li onClick="changeProductQuantity('+pid+',5)">5 '+cqty5+'</li></ul>';
	$('.quaList span').html(QtyList);	
};

function changeProductQuantity(pid,nqty){
	
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=updateprodqty&pid='+pid+'&qty='+nqty,
	type: "GET",
	success: function(data){ 
	    window.location.href = base_url+'/cart';
		$('.frontloader').hide();
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}
	});
	console.log(pid +'-'+ nqty);	

	
}

function addto_cartcombo(prodone,prodtwo){
	
	//
	
	
};


function buy_now(prodid){
	
	var noofprod = $('.noofprod').text();
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=addtobasket&pid='+prodid+'&qty='+noofprod,
	type: "GET",
	success: function(data){ 
	    window.location.href = base_url+'/cart';
		$('.frontloader').hide();
		$('.btn-addtobasket').addClass('disabled');
		showMessage('Added to cart!');
		var curItem = $('.cart-count').text();
		$('.cart-count').text(parseInt(curItem)+1);
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});	
	
};


function addto_basket(prodid){
	
	var noofprod = $('.noofprod').text();
	if(noofprod=="" || noofprod==null){
		noofprod = 1;
	}
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=addtobasket&pid='+prodid+'&qty='+noofprod,
	type: "GET",
	success: function(data){ 
	    $('.frontloader').hide();
		$('.btn-addtobasket').addClass('disabled');
		showMessage('Added to cart!');
		var curItem = $('.cart-count').text();
		$('.cart-count').text(parseInt(curItem)+1);
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});
	
};


function removeCartitem(pid){
	
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=removetobasket&pid='+pid,
	type: "GET",
	success: function(data){ 
	    window.location.reload();
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});	
	
}


function addto_shortlist(prodid){
	
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=addtoshortlisted&pid='+prodid,
	type: "GET",
	success: function(data){ 
	    $('.frontloader').hide();
		$('.btn-shortlist').addClass('disabled');
		showMessage('Saved to Wishlist!');
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});	
	
};

function removeto_shortlist(prodid){
	
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=removetoshortlisted&pid='+prodid,
	type: "GET",
	success: function(data){ 
	    $('.frontloader').hide();
		$('#'+prodid).remove();
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});		
	
	
};


function movetoShortlist(pid){
	
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=movetoshortlist&pid='+pid,
	type: "GET",
	success: function(data){ 
	    window.location.reload();
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});	
	
};


function moveto_basket(pid){
	
	$('.frontloader').show();
	$.ajax({
	url: base_url+'/shopping-manager?action=movetobasket&pid='+pid,
	type: "GET",
	success: function(data){ 
	    window.location.reload();
		},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});
	
}

// finish order placing
function place_cod_order(){
	
    $('.processing-order').fadeIn();
	$('.payment-option').hide();
	setTimeout(function(){ window.location.href=base_url+"/order-confirmed";}, 3000);

};


function finish_order_placeing(oid){
	//
	setTimeout(function(){ window.location.href=base_url+"/order-confirmed";}, 3000);
}



function addgiftwrap(){
	//
	var gift_recipient_name = $('#gift_recipient_name').val();
	var geft_sender_name = $('#geft_sender_name').val();
	var gift_message = $('#gift_message').val();
	
	if(geft_sender_name == "" || geft_sender_name == null){
		$('#geft_sender_name').addClass('missing-field'); $('#geft_sender_name').focus();
	}else if(gift_recipient_name == "" || gift_recipient_name == null){
		$('#gift_recipient_name').addClass('missing-field'); $('#gift_recipient_name').focus();
	}else if(gift_message == "" || gift_message == null){
		$('#gift_message').addClass('missing-field'); $('#gift_message').focus();
	}else{
		
		$('.frontloader').show();
		$.ajax({
		url: base_url+'/shopping-manager?action=addgiftwrap',
		type: "GET",
		success: function(data){ 
			$('.frontloader').hide();
			showMessage('Gift Wrap Added to Your Order!');
			setTimeout(function(){ window.location.reload();}, 1000);
			},
		error: function() {
			$('.frontloader').hide();
			alert('something went wrong, try again!');
		}	  
		});		
	}	
	
};


function showMessage(str){	
	$('#actionMessage').html(str);
	$('#actionMessage').fadeIn("slide");
	setTimeout(function(){ $("#actionMessage").fadeOut("slide");}, 3000);	
}

function showwrapoption(){	
	$('.packaging-option').fadeIn();
	$('.cart-wrapper').show("slide", { direction: "left" }, 1000);
}
function closewrapper(){
	$('.packaging-option').fadeOut();
	$('.payment-option').fadeOut();
	$('.cart-wrapper').hide("slide", { direction: "right" }, 1000);	
}
function showpaymentoption(){	
	$('.payment-option').fadeIn();
	$('.cart-wrapper').show("slide", { direction: "left" }, 1000);
}




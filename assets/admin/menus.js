// JavaScript Document
$(document).ready(function(e) {
    
	getparentmenus('admParentmenu');
	getfootermenus('admBottommenu');
	
	$('.addParentmenu').click(function(e) {
       $('#pmenuModal').modal({ backdrop: 'static', keyboard: false}); 
    });	
    $('.addChildmenu').click(function(e) {
       $('#cmenuModal').modal({ backdrop: 'static', keyboard: false}); 
    });	
    $('.addBottommenu').click(function(e) {
       $('#foomenuModal').modal({ backdrop: 'static', keyboard: false}); 
    });	
	
	$('.addNewchild').click(function(e) {
		$('.panelTitle').html("Add Category Menus");
		$('.addNewparent').removeClass('disabled');
		$('.addNewchild').addClass('disabled');
		$('#divparentmenu').hide();
		$('#divchildmenus').show();
		getparent_categories();
	});	
	
	$('.addNewparent').click(function(e) {
		$('.panelTitle').html("Add Parent Menu");
		$('.addNewparent').addClass('disabled');
		$('.addNewchild').removeClass('disabled');
		$('#divparentmenu').show();
		$('#divchildmenus').hide();
	});	
	

	
	// add parent menus	
	$("#frmMmenu").submit(function(e){
	e.preventDefault();	
	var form = $(this);
	$('#savepmenu').prop('disabled',true);
	$('#savepmenu').addClass('disabled');
	$('#savepmenu').val('Wait ...');
	  $.ajax({
	  url: base_url+'/admin/managemenus?action=saveparents',
	  type: "POST",
	  dataType: 'json',
	  data: form.serialize(),
	  success: function(data){
		  $('#savepmenu').prop('disabled',false);
		  $('#savepmenu').removeClass('disabled');
		  $('#savepmenu').val('SAVE MENU');
		  $('#refrmMmenu').click();
		  getparentmenus ('admParentmenu');		  		  
          $('.pmessage').show();
		  $('.pmessage').html(data.message);
		  setTimeout(function(){ $(".pmessage").hide()}, 5000);
		  $('.txt_csrfname').val(data.token);
	  },
	  error: function() {
		  $('#savepmenu').prop('disabled',false);
		  $('#savepmenu').removeClass('disabled');
		  $('#savepmenu').val('SAVE MENU');
		  $('.txt_csrfname').val(data.token);
		  alert('something went wrong, try again!');
	  }	  
	  });
	}); 
		
	
	// add child menus
	$("#frmChildmenu").submit(function(e){
	e.preventDefault();
	var menu_parent = $('#menu_parent').val();
	if(menu_parent == "" || menu_parent == null){
		alert("Select a parent category!");
	}else{
		var form = $(this);
		$('#savecmenu').prop('disabled',true);
		$('#savecmenu').addClass('disabled');
		$('#savecmenu').val('Wait ...');
		  $.ajax({
		  url: base_url+'/admin/managemenus?action=savechilds',
		  type: "POST",
		  dataType: 'json',
		  data: form.serialize(),
		  success: function(data){
			  $('#savecmenu').prop('disabled',false);
			  $('#savecmenu').removeClass('disabled');
			  $('#savecmenu').val('SAVE MENU');
			  $('#refrmChmenu').click();
			  getparentmenus('admParentmenu');
			  getparent_categories();
			  $('.pmessage').show();
			  $('.pmessage').html(data.message);
			  setTimeout(function(){ $(".pmessage").hide()}, 5000);
			  $('.txt_csrfname').val(data.token);
		  },
		  error: function() {
			  $('#savecmenu').prop('disabled',false);
			  $('#savecmenu').removeClass('disabled');
			  $('#savecmenu').val('SAVE MENU');
			  $('.txt_csrfname').val(data.token);
			  alert('something went wrong, try again!');
		  }	  
		  });
	}
	});	
	
	  
	// add foo menu
	$("#frmFoomenus").submit(function(e){
	e.preventDefault();
	var form = $(this);
	$('#savefoomenu').prop('disabled',true);
	$('#savefoomenu').addClass('disabled');
	$('#savefoomenu').val('Wait ...');
	  $.ajax({
	  url: base_url+'/admin/managemenus?action=addfoomenu',
	  type: "POST",
	  dataType: 'json',
	  data: form.serialize(),
	  success: function(data){
		  $('#savefoomenu').prop('disabled',false);
		  $('#savefoomenu').removeClass('disabled');
		  $('#savefoomenu').val('SAVE MENU');
		  $('#resetFform').click();
		  getfootermenus('admBottommenu');
          $('#stsmessage').show();
		  $('#stsmessage').html(data.message);
		  setTimeout(function(){ $("#stsmessage").hide()}, 5000);		  
		  $('.txt_csrfname').val(data.token);
	  },
	  error: function() {
		  $('#savefoomenu').prop('disabled',false);
		  $('#savefoomenu').removeClass('disabled');
		  $('#savefoomenu').val('SAVE MENU');
		  $('.txt_csrfname').val(data.token);
		  alert('something went wrong, try again!');
	  }	  
	  });
	});	  	
			
});


function getparent_categories(){	
	$('#savecmenu').prop('disabled',true);
	$('#savecmenu').addClass('disabled');
	$('#savecmenu').val('Wait ...');	
	$.ajax({
	url: base_url+'/admin/managemenus?action=get_pcategories',
	type: "GET",
	success: function(data){ 
	  $('#menu_parent').html(data);
	  $('#savecmenu').prop('disabled',false);
	  $('#savecmenu').removeClass('disabled');
	  $('#savecmenu').val('SAVE MENU');	
	},
	error: function() {	console.log('something went wrong, parent categories not loaded!');	}	  
	});
}

function create_url(str){	
  var utype = $('#url_type').val();
  var txt = $('#parent_menu_title').val();
  var txt = encodeURIComponent(window.btoa(txt));
  if(utype == "" || utype == null){ alert('Select URL Type!'); }else if(txt == "" || txt == null){ alert('Enter menu title!');}else{
	 $.ajax({
	  url: base_url+'/admin/managemenus?action=get_menu_slug&newslug='+txt,
	  type: "GET",
	  success: function(slug){ 	  
		  if(utype == 'page'){
			  var nurl = base_url+'/'+slug;
		  }else if(utype == 'post'){
			  var nurl = base_url+'/blog/'+slug;
		  }else if(utype == 'product'){
			  var nurl = base_url+'/products/'+slug;
		  }	  
		  $('#'+str).val(nurl);
	  },
	  error: function() {	console.log('something went wrong, slug not created!');	}	  
	  });
  }
}

function create_prod_url(str){	
  var txt = $('#child_menu_title').val();
  var txt = encodeURIComponent(window.btoa(txt));
  if(txt == "" || txt == null){ alert('Enter menu title!');}else{	  
	 $.ajax({
	  url: base_url+'/admin/managemenus?action=get_menu_slug&newslug='+txt,
	  type: "GET",
	  success: function(slug){	  
		  var nurl = base_url+'/products/'+slug;	  
		  $('#'+str).val(nurl);		
	  },
	  error: function() {	console.log('something went wrong, slug not created!');	}	  
	  });  		
  }
}

function getparentmenus(menutype){	
	$.ajax({
	url: base_url+'/admin/managemenus?action=getmenus&menutype='+menutype,
	type: "GET",
	success: function(data){
		  $('#'+menutype).html(data);	
	},
	error: function() {
		console.log('something went wrong, menu not loaded!');
	}	  
	});	
};

function getfootermenus(menutype){
	$.ajax({
	url: base_url+'/admin/managemenus?action=getmenus&menutype='+menutype,
	type: "GET",
	success: function(data){
		  $('#'+menutype).html(data);	
	},
	error: function() {
		console.log('something went wrong, menu not loaded!');
	}	  
	});
}

/* //  edit/ delete  main menu // */

function editMenu(str){
  $('#editMenModal').modal({ backdrop: 'static', keyboard: false});
  $.ajax({
  url: base_url+'/admin/managemenus?action=editchildmenu&menuid='+str,
  type: "GET",
  success: function(data){
	  $('.editablemenu').html(data);	  	
  },
  error: function() {
	  console.log(str+' something went wrong, editable content not loaded!');
  }	  
  });	
}

function deleteMenu(str){
  if(confirm('Are you sure, delete this menu?')){		
	$('.globalLoader').show();
	$.ajax({
	url: base_url+'/admin/managemenus?action=deletemenus&mid='+str,
	type: "GET",
	success: function(data){
		getparentmenus('admParentmenu');
		$('.globalLoader').hide();
		console.log(data);	
	},
	error: function() {
		$('.globalLoader').hide();
		console.log(str+' something went wrong, menu not deleted!');
	}	  
	});					
  }
}

/* ---------------------- */

function editParent(str){	
  $('#editptModal').modal({ backdrop: 'static', keyboard: false});
  $.ajax({
  url: base_url+'/admin/managemenus?action=editmainmenu&menuid='+str,
  type: "GET",
  success: function(data){
	  $('.editableparent').html(data);	
  },
  error: function() {
	  console.log(str+' something went wrong, editable content not loaded!');
  }	  
  });	
};


function deleteParent(str){
  if(confirm('Are you sure, also related menus will be deleted!')){		
	  $('.globalLoader').show();
	  $.ajax({
	  url: base_url+'/admin/managemenus?action=deleteparent&mid='+str,
	  type: "GET",
	  success: function(data){
		  getparentmenus ('admParentmenu');
		  $('.globalLoader').hide();
		  console.log(data);	
	  },
	  error: function() {
		  $('.globalLoader').hide();
		  console.log(str+' something went wrong, menu not deleted!');
	  }	  
	  });					
  }	
}



/* ------------------------------ */



function editFoo(str){	
  $('#editfoModal').modal({ backdrop: 'static', keyboard: false});
  $.ajax({
  url: base_url+'/admin/managemenus?action=editfoo&mid='+str,
  type: "GET",
  success: function(data){
	  $('.editablefooter').html(data);	
  },
  error: function() {
	  console.log(str+' something went wrong, editable content not loaded!');
  }	  
  });	
};


function deleteFoo(str){
	if(confirm('Are you sure, delete selected?')){		
	$('.globalLoader').show();
	$.ajax({
	url: base_url+'/admin/managemenus?action=deletefoo&mid='+str,
	type: "GET",
	success: function(data){
		$('.globalLoader').hide();
		getfootermenus('admBottommenu');
		console.log(data);	
	},
	error: function() {
		$('.globalLoader').hide();
		console.log(str+' something went wrong, menu not deleted!');
	}	  
	});					
	}	
}

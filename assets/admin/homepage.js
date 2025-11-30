// JavaScript Document
$(document).ready(function(){
  var _URL = window.URL || window.webkitURL;
  $(document).on('change','#itemFile' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 500 || this.height != 500){
			  alert('Incorrect Image Size! required 500x500px');
			  $('input[name=itemFile').val('');
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  // show added brands
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getBrandsadded&brands=',
  type: "GET",
  success: function(data){
	  $('#brandLists').html(data);
	  //console.log(data);
  },
  error: function() {
	  alert('something went wrong, try again!');
  }	  
  });
  
  // show brand stores
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getaddedStores&storetype=brandstores',
  type: "GET",
  success: function(data){
	  $('#brandtStoresList').html(data);
	  //console.log(data);
  },
  error: function() {
	  alert('something went wrong, try again!');
  }	  
  });  
    
  // show sport stores  
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getaddedStores&storetype=spoertstores',
  type: "GET",
  success: function(data){
	  $('#sportStoresList').html(data);
	  //console.log(data);
  },
  error: function() {
	  alert('something went wrong, try again!');
  }	  
  }); 
  
  // show gadget stores 
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getaddedStores&storetype=gadgetstores',
  type: "GET",
  success: function(data){
	  $('#gadgetStoreList').html(data);
	  //console.log(data);
  },
  error: function() {
	  alert('something went wrong, try again!');
  }	  
  });  
  
  // select thumbnail images
  $('.imgthumbnail').on('click', function(){
	  $('#uploaderid').val( 'img'+ $(this).attr("id") );
	  $('#sizesh').val($(this).attr('sizesh'));
	  $('#sizesv').val($(this).attr('sizesv')); 
	  $('#prodUploader').click();
  });
  
  $(document).on('change','#prodUploader' , function(){    
  var file, img;
  var sizesh = $('#sizesh').val();
  var sizesv = $('#sizesv').val();
  if ((file = this.files[0])) {
	  img = new Image();
	  img.onload = function () {
		  if(this.width != sizesh || this.height != sizesv){
			alert('Incorrect Image Size! required '+sizesh+'x'+sizesv+'px');
		  }else{
			var newStr = $('#uploaderid').val();
			var imgHolderId = newStr.replace('img','');
			console.log(imgHolderId);
			$('#fileUploader').submit();			
			let reader = new FileReader();
			reader.onload = function(event){
			  $('#'+imgHolderId).html('<img src="'+event.target.result+'">');
			}
			reader.readAsDataURL(file);
		  }
	  };
	  img.src = _URL.createObjectURL(file);
  }
  });  
  
  $("#fileUploader").submit(function(e){	  
	e.preventDefault();
	$('.globalLoader').show();
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveImages',
	type: "POST",
	data:new FormData(this),
	processData:false,
	contentType:false,
	cache:false,
	async:false,	
	dataType: 'json',
	success: function(data){
		$('.globalLoader').hide();
		document.getElementById(data.uploaderid).value=data.imgUrl;
		$('.txt_csrf').val(data.token);
		console.log(data);
	},
	error: function() {
		$('.globalLoader').hide();
		alert('something went wrong, try again!');
	}	  
	});	  
  });
    
  
  $('.globalLoader').show();
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getCategories&typeis=parent',
  type: "GET",
  success: function(data){
	  $('.globalLoader').hide();	  
	  $('.ptCategories').append(data); 
  },
  error: function() {
	  $('.globalLoader').hide();
	  alert('something went wrong, try again!');
  }	  
  });
  
  // alert minimum banners should be
  var bnrdiv = document.getElementById('addedBnrs');
  var totalBnr = bnrdiv.getElementsByClassName('added_bnrs').length;
  if( parseInt(totalBnr) < 3){ $('.bnrCounter').show();}  	
		
  /* ------- home banner uploads ------------- */
  var custImageWidth = 1920, custImageHeight = 600;
  Dropzone.autoDiscover = false;  			 
  var myDropzone = new Dropzone("div#myDrop",{ 
	   paramName: "files",
	   addRemoveLinks: true,
	   uploadMultiple: true,
	   autoProcessQueue: false,
	   parallelUploads: 5,
	   maxFilesize: 5,// MB
	   acceptedFiles: ".png, .jpeg, .jpg, .gif, .webp",
	   url: base_url+"/admin/homepage-settings?action=saveBlock&homeblock=homebanners",
  });
  
  myDropzone.on("thumbnail", function(file) {
	  if (file.width != custImageWidth || file.height != custImageHeight) {
		  alert('Incorrect banner size, please select image within sizes 1920x600px.');
		  $('.dz-preview').remove();
	  }
  });  
  
  myDropzone.on("sending", function(file, xhr, formData) {	
	var filenames = [];				   
	$('.dz-preview .dz-filename').each(function() {
	  filenames.push($(this).find('span').text());
	});			 
	formData.append('filenames', filenames);	
    var tokens = $('#csrf_test_name').val();
    formData.append('csrf_test_name', tokens);	
  });
   
  myDropzone.on("success", function(file, message){
		$('.globalLoader').hide();
		$('.txt_csrf').val(message.token);
		$('.pmessage').show();
		$('.pmessage').html(message.result);
		setTimeout(function(){ $(".pmessage").hide(); window.location.reload();}, 3000);
	    //console.log(message.result);
  });	
  myDropzone.on("error", function (data) {
	   $('.globalLoader').hide();
	   $('.pmessage').show();
	   $(".pmessage").html('There is some thing wrong, Please try again!');
	   setTimeout(function(){ 
	   $(".pmessage").hide();}, 5000);
	   //console.log(data); 	   
  });	
  myDropzone.on("complete", function(file) {
	  myDropzone.removeFile(file);
  });
  	
  $("#savebnrs").on("click",function (){
	  // validate allowed numbers	  
      var container_div = document.getElementById('addedBnrs');
      var addedBanners = container_div.getElementsByClassName('added_bnrs').length;
	  var addable = (8 - parseInt(addedBanners));
      var newselected = document.getElementsByClassName('dz-preview');	  
	  if(addedBanners >= 8){
		  alert('Max allowed banners already added!');
	  }else if($(".dropzone").hasClass("dz-started") === false){  
	   	  alert('Add minimum one banner image!');
	  }else{
	      $('.globalLoader').show();
	      myDropzone.processQueue();
	  }
  });
  
  

  // BLOCK ONE START
  $('#seasonBanner_img_one').click(function(){
	  $('#seasonBannerOne').click();
  });
  $(document).on('change','#seasonBannerOne' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1280 || this.height != 300){
				  alert('Incorrect Image Size! required 1280x300px');
				  $('#seasonBannerOne').val('');
			  }else{
				  if (file){
					let reader = new FileReader();
					reader.onload = function(event){
					  $('#seasonBanner_img_one').html('<img src="'+event.target.result+'">');
					}
					reader.readAsDataURL(file);
				  };				  
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });
  $('#seasonBanner_img').click(function(){
	  $('#seasonBanner').click();
  });
  $(document).on('change','#seasonBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1280 || this.height != 750){
				  alert('Incorrect Image Size! required 1280x750px');
				  $('#seasonBanner').val('');
			  }else{
				  if (file){
					let reader = new FileReader();
					reader.onload = function(event){
					  $('#seasonBanner_img').html('<img src="'+event.target.result+'">');
					}
					reader.readAsDataURL(file);
				  };				  
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });
  $("#frmOne").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		//console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });


  //BLOCK SECOND START  
  $("#frmTree").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		//console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });

  //BLOCK FOUR START  
  $("#frmFour").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });

  //BLOCK FIVE START  
  $("#frmFive").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		//console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });


  // BLOCK SIX
  
  
  // BLOCK SEVEN
  $('#dailyCare_img').click(function(){
	  $('#dailyCarebanner').click();
  });
  $(document).on('change','#dailyCarebanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 250){
			      alert('Incorrect Image Size! required 1230x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
				  $('#dailyCare_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);				  
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });
  $("#frmSeven").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		//console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });

  // BLOCK EIGHT
  $('#feedingBnr').click(function(){
	  $('#FeedingBanner').click();
  });
  $(document).on('change','#FeedingBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 250){
			      alert('Incorrect Image Size! required 1230x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#feedingBnr').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  $("#frmEight").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });
  
  
  // BLOCK NINE
  $('#toysBanner_img').click(function(){
	  $('#toysBanner').click();
  });
  $(document).on('change','#toysBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 250){
			      alert('Incorrect Image Size! required 1230x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#toysBanner_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  $("#frmTen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });  

  // BLOCK TEN
  $('#gearBanner_img').click(function(){
	  $('#gearBanner').click();
  });
  $(document).on('change','#gearBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 250){
			      alert('Incorrect Image Size! required 1230x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#gearBanner_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  
  $("#frmEleven").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });

  // BLOCK ELEVEN/TWELVE  
  $('#buildBnr1_img').click(function(){
	  $('#buildBnr1').click();
  });
  $(document).on('change','#buildBnr1' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 400 || this.height != 250){
			      alert('Incorrect Image Size! required 400x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#buildBnr1_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });
  
  $('#buildBnr2_img').click(function(){
	  $('#buildBnr2').click();
  });
  $(document).on('change','#buildBnr2' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 400 || this.height != 250){
			      alert('Incorrect Image Size! required 400x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#buildBnr2_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });
  
  $('#buildBnr3_img').click(function(){
	  $('#buildBnr3').click();
  });
  $(document).on('change','#buildBnr3' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 400 || this.height != 250){
			      alert('Incorrect Image Size! required 400x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#buildBnr3_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });      
  
  $('#libraryBanner_img').click(function(){
	  $('#libraryBanner').click();
  });
  $(document).on('change','#libraryBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 250){
			      alert('Incorrect Image Size! required 1230x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#libraryBanner_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
    
  $("#frmTwelve").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });


  // BLOCK THIRTEEN
  $('#bnrsport_img').click(function(){
	  $('#bnrsport').click();
  });
  $(document).on('change','#bnrsport' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 650 || this.height != 250){
			      alert('Incorrect Image Size! required 650x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#bnrsport_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  
  $("#frmThirteen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });


  // BLOCK FORTEEN
  $('#bnrgadget_img').click(function(){
	  $('#bnrgadget').click();
  });
  $(document).on('change','#bnrgadget' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 650 || this.height != 250){
			      alert('Incorrect Image Size! required 650x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#bnrgadget_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  
  $("#frmForteen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });

  // BLOCK 15/12
  $('#nursaryBanner_img').click(function(){
	  $('#nursaryBanner').click();
  });
  $(document).on('change','#nursaryBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 250){
			      alert('Incorrect Image Size! required 1230x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#nursaryBanner_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  
  $("#frmFifteen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });
  

  // BLOCK 16/13
  $('#healthBanner_img').click(function(){
	  $('#healthBanner').click();
  });
  $(document).on('change','#healthBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 350){
			      alert('Incorrect Image Size! required 1230x350px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#healthBanner_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  
  $("#frmSixteen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });  
  
  
  // BLOCK 17/14
  $("#frmSeventeen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });  


  // BLOCK 18/15
  $('#momsBanner_img').click(function(){
	  $('#momsBanner').click();
  });
  $(document).on('change','#momsBanner' , function(){    
	  var file, img;
	  if ((file = this.files[0])) {
		  img = new Image();
		  img.onload = function () {
			  if(this.width != 1230 || this.height != 250){
			      alert('Incorrect Image Size! required 1230x250px');
			  }else{
				  let reader = new FileReader();
				  reader.onload = function(event){
					$('#momsBanner_img').html('<img src="'+event.target.result+'">');
				  }
				  reader.readAsDataURL(file);
			  }
		  };
		  img.src = _URL.createObjectURL(file);
	  }
  });  
  
  $("#frmEighteen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });

$('#imgOnebl19').click(function(){
	  $('#bl19_bnrone').click();
});
$(document).on('change','#bl19_bnrone' , function(){    
    var file, img;
    if ((file = this.files[0])) {
        img = new Image();
        img.onload = function () {
            if(this.width != 322 || this.height != 155){
			    alert('Incorrect Image Size! required 322x155px');
			}else{
				let reader = new FileReader();
				reader.onload = function(event){
				  $('#imgOnebl19').html('<img src="'+event.target.result+'">');
				}
				reader.readAsDataURL(file);
			}
        };
        img.src = _URL.createObjectURL(file);
    }
});

$('#imgThreebl19').click(function(){
  $('#bl19_bnrthree').click();
});
$(document).on('change','#bl19_bnrthree' , function(){    
    var file, img;
    if ((file = this.files[0])) {
        img = new Image();
        img.onload = function () {
            if(this.width != 322 || this.height != 155){
			    alert('Incorrect Image Size! required 322x155px');
			}else{
				let reader = new FileReader();
				reader.onload = function(event){
				  $('#imgThreebl19').html('<img src="'+event.target.result+'">');
				}
				reader.readAsDataURL(file);
			}
        };
        img.src = _URL.createObjectURL(file);
    }
});

$('#imgTwobl19').click(function(){
	$('#bl19_bnrtwo').click();
});
$(document).on('change','#bl19_bnrtwo' , function(){    
    var file, img;
    if ((file = this.files[0])) {
        img = new Image();
        img.onload = function () {
            if(this.width != 382 || this.height != 155){
			    alert('Incorrect Image Size! required 382x155px');
			}else{
				let reader = new FileReader();
				reader.onload = function(event){
				  $('#imgTwobl19').html('<img src="'+event.target.result+'">');
				}
				reader.readAsDataURL(file);
			}
        };
        img.src = _URL.createObjectURL(file);
    }
});
  
  $("#frmNinteen").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	var blockID = $(this).attr("name");
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock='+blockID,
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.message);
		$('.globalLoader').hide();
		$('.pmessage').show();
		$('.pmessage').html(data.message);
		setTimeout(function(){ $(".pmessage").hide()}, 5000);
		$('.txt_csrf').val(data.token);
	},
	error: function() {
		$('.globalLoader').hide();
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
	}	  
	});
  });

  //  ADD ITEMS
  $("#ItemAdder").submit(function(e){
  e.preventDefault();
	$('.globalLoader').show();
	$('#ItemAdderBTN').val('Saving...');
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=addItems',
	type: "POST",
    data:new FormData(this),
    processData:false,
    contentType:false,
    cache:false,
    async:false,	
	dataType: 'json',
	success: function(data){
		console.log(data.itemId);
		$('.globalLoader').hide();
		$('#ItemAdderBTN').val('ADD ITEM');
		$('#'+data.itemId).val(data.category);
		console.log(data.categoryImg);
		if(data.categoryImg != ''){	
		  document.getElementById('iMg'+data.itemId).innerHTML='<img src="'+base_url+'/uploads/home/'+data.categoryImg+'">';
		}
		document.getElementById(data.itemId).value = data.category;
		$('.pmessage').show();
		$('.pmessage').html('Item created successfully');
		setTimeout(function(){ $(".pmessage").hide()}, 2000);
		$('#pacatListModal').modal('hide');
		$('.txt_csrf').val(data.token);
		$("#ItemAdderReset").click();
	},
	error: function() {
		$('.globalLoader').hide();
		$('#ItemAdderBTN').val('ADD ITEM');
		$('.txt_csrf').val(data.token);
		alert('something went wrong, try again!');
		window.location.reload();
	}	  
	});
  });  
  
  // open brand selector
  $('#brandLists').click(function(e) {
	$('.globalLoader').show();
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=getBrands',
	type: "GET",
	success: function(data){
		$('.globalLoader').hide();
		$('#brandListModal').modal({ backdrop: 'static', keyboard: false});	  
		$('.mybrandList').html(data); 
	},
	error: function() {
		$('.globalLoader').hide();
		alert('something went wrong, try again!');
	}	  
	});
  });

  // open brand store selector
  $('.storesApp').click(function(e) {
	$('.globalLoader').show();
	var clickedid = $(this).attr('id');
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=getBrandStores&addto='+clickedid,
	type: "GET",
	success: function(data){
		$('.globalLoader').hide();
		$('#brandstoreListModal').modal({ backdrop: 'static', keyboard: false});	  
		$('.brandstoreList').html(data); 
	},
	error: function() {
		$('.globalLoader').hide();
		alert('something went wrong, try again!');
	}	  
	});
  });


 $(document).on('change','.ptCategories' , function(){
	
	var selectedVal = $(this).find(":selected").val();
	var selectedId = $(this).attr("id");	
		
	$('.ptCategories option:selected').each(function(){
		var thisVal = (this.value);
		var thisId = $(this).parent().attr('id');
		if(thisVal == selectedVal && thisId != selectedId){
		   alert("This category already selected!");
		   console.log(selectedId);
		   $('#'+selectedId).val('');
		   return false;
		}
		
	});
  });
  

// end ready doc
});


function setSlug(elem){
	$('#catSlug').val( $(elem).find(":selected").val() );
	$('#catText').val($(elem).find(":selected").text() );
}

function addStore(ids){	
  var strid = ids.slice(0, -4); 
  var selectedBrds = $('input[name="brands"]:checked').map(function () {  
        return this.value;
        }).get().join(","); 
  $('.globalLoader').show();
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getstoreAdded&stores='+selectedBrds,
  type: "GET",
  success: function(data){
	  $('.globalLoader').hide();	  
	  $('#'+strid).val(selectedBrds);
	  $('#'+ids).html(data);
	  $('#brandstoreListModal').modal('hide');	  
  },
  error: function() {
	  $('.globalLoader').hide();
	  $('#brandstoreListModal').modal('hide');
	  alert('something went wrong, try again!');
  }	  
  });	
};


function addBrands(){	
  var selectedBrds = $('input[name="brands"]:checked').map(function () {  
        return this.value;
        }).get().join(","); 
  $('.globalLoader').show();
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getBrandsadded&brands='+selectedBrds,
  type: "GET",
  success: function(data){
	  $('.globalLoader').hide();	  
	  $('#shopby_brand').val(selectedBrds);
	  $('#brandLists').html(data);
	  $('#brandListModal').modal('hide');	  
  },
  error: function() {
	  $('.globalLoader').hide();
	  $('#brandListModal').modal('hide');
	  alert('something went wrong, try again!');
  }	  
  });	
}

function getCategories(){
  $('.globalLoader').show();
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=getCategories&typeis=parent',
  type: "GET",
  success: function(data){
	  $('.globalLoader').hide();	  
	  $('.ptCategories').append(data); 
  },
  error: function() {
	  $('.globalLoader').hide();
	  alert('something went wrong, try again!');
  }	  
  });
};


function addCatitems(mcid,ids){  
  var prcat = $('#'+mcid).val();
  var chcat = $('#'+ids).val();
  var blkTitle = $('#'+ids).attr("rel");
  var itemId = ids;
  // if input blank
  if(chcat == ""){  
	  if(prcat == ""){
		  alert('Select a category first!');
	  }else{
		$('.globalLoader').show();
		$.ajax({
		url: base_url+'/admin/homepage-settings?action=getCategories&typeis=childs&pcat='+prcat,
		type: "GET",
		success: function(data){
			$('.globalLoader').hide();
			$('#pacatListModal').modal({ backdrop: 'static', keyboard: false});	  
			$('#pacatList').html(data);
			$('#itemId').val(itemId); 
		},
		error: function() {
			$('.globalLoader').hide();
			alert('something went wrong, try again!');
		}	  
		});
	  };	  
  }else{	  
	  // get item vals
	  $('.globalLoader').show();
	  $.ajax({
	  url: base_url+'/admin/homepage-settings?action=getIteminfo&items='+blkTitle+'&pcat='+prcat,
	  type: "GET",
	  dataType: 'json',
	  success: function(data){
		  $('.globalLoader').hide();
		  $('#pacatListModal').modal({ backdrop: 'static', keyboard: false});
		  $('#pacatList').html('<option value="'+data.catSlug+'" selected>'+data.catText+'</option>'+data.ChildItems);
		  $('#parentCategory').val(prcat);
		  $('#itemId').val(itemId);
		  $('#itemName').val(data.itemName);
		  $('#item_title').val(data.item_title);
		  $('#item_subtitle').val(data.item_subtitle);
		  $('#btnTxt').val(data.btnTxt);
		  $('#btnUrl').val(data.btnUrl);
		  $('#catSlug').val(data.catSlug);
		  $('#catText').val(data.catText);
		  $('.txt_csrf').val(data.token);
	  },
	  error: function() {
		  $('.globalLoader').hide();
		  alert('something went wrong, details not loaded!');
	  }	  
	  });
  };
};


function addCatitemsd(elem){
	
  var rowid = $(elem).attr('rel');
  var e = document.getElementById(rowid);
  var prcat = e.options[e.selectedIndex].value;  
  var itemId = $(elem).attr('id');
  var chcat = $('#'+itemId).val();
  var newStr = $(elem).attr('name');  
  var thisItemname = newStr.replace('[]','');
	
  if(prcat == ""){
	  alert('Select a category first!');
  }else{
	$('.globalLoader').show();
	$.ajax({
	url: base_url+'/admin/homepage-settings?action=getCategories&typeis=childs&pcat='+prcat,
	type: "GET",
	success: function(data){
		$('.globalLoader').hide();
		$('#pacatListModal').modal({ backdrop: 'static', keyboard: false});	  
		$('#pacatList').html(data);
		$('#parentCategory').val(prcat);
		$('#itemId').val(itemId);
		$('#itemName').val(thisItemname);
	},
	error: function() {
		$('.globalLoader').hide();
		alert('something went wrong, try again!');
	}	  
	});
  }
	
};



function removebnr(bnr){
  $('.globalLoader').show();
  $.ajax({
  url: base_url+'/admin/homepage-settings?action=saveBlock&homeblock=updateBanners&removalcont='+bnr,
  type: "GET",
  success: function(data){
	  //console.log(data);
	  $('.globalLoader').hide();
	  $('.pmessage').show();
	  $('.pmessage').html(data);
	  setTimeout(function(){ 
		 $(".pmessage").hide();
		 window.location.reload();
		 }, 2000);
  },
  error: function() {
	  $('.globalLoader').hide();
	  alert('something went wrong, try again!');
  }	  
  });
};

function addRows(blid){
	
	var blkID = 'mCat' + Math.floor(Math.random() * 999);
	var newBlock = '<div class="row position-relative pt-2"><div class="removeItem" onclick="removeItem(this)" style="top:44px"><i class="fas fa-times-circle text-danger"></i></div><div class="col-md-3"><label>Category</label><select name="rowCategory[]" class="form-control ptCategories" required id="'+blkID+'"><option value="" selected>Select category</option></select></div><div class="col-md-3 position-relative"><label>Item 1</label><div class="itemTumb" id="iMgitm1'+blkID+'"></div><input type="text" name="rowItem1[]" class="form-control" value="" id="itm1'+blkID+'" rel="'+blkID+'" onclick="addCatitemsd(this)" required></div><div class="col-md-3 position-relative"><label>Item 2</label><div class="itemTumb" id="iMgitm2'+blkID+'"></div><input type="text" name="rowItem2[]" class="form-control" value="" id="itm2'+blkID+'" rel="'+blkID+'" onclick="addCatitemsd(this)" required></div><div class="col-md-3 position-relative"><label>Item 3</label><div style="right:35px" class="itemTumb" id="iMgitm3'+blkID+'"></div><div class="mr-4"><input type="text" name="rowItem3[]" class="form-control" value="" id="itm3'+blkID+'" rel="'+blkID+'" onclick="addCatitemsd(this)" required></div></div></div>';
	$('#'+blid).append(newBlock);
	getCategories();
	
};

function addprodRows(blid){
	
	var thumID = blid + Math.floor(Math.random() * 9999);
	var newBlock = '<div class="row position-relative pt-3"><div class="removeItem" style="top:25px" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div><div class="col-md-3"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required></div><div class="col-md-3"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required></div><div class="col-md-3"><input type="number" name="disCount[]" class="form-control" placeholder="Discount%"></div><div class="col-md-3"><input type="hidden" name="prodImg[]" id="img'+thumID+'" class="form-control fileselector" placeholder="upload image (250x250px)"><div class="imgthumbnail" id="'+thumID+'" onClick="addImages(this.id,250,250);"></div></div></div>';
	$('#'+blid).append(newBlock);
	
}

function addprodRowss(blid){
	
	var thumID = blid + Math.floor(Math.random() * 9999);
	var newBlock = '<div class="row position-relative pt-3"><div class="removeItem" style="top:25px" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div><div class="col-md-3"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required></div><div class="col-md-3"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required></div><div class="col-md-3"><input type="number" name="disCount[]" class="form-control" placeholder="Discount%"></div><div class="col-md-3"><input type="hidden" name="prodImg[]" id="img'+thumID+'" class="form-control fileselector" placeholder="upload image (250x290px)"><div class="imgthumbnail" id="'+thumID+'" onClick="addImages(this.id,250,290);"></div></div></div>';
	$('#'+blid).append(newBlock);
	
}

function addprodRowsss(blid){
	
	var thumID = blid + Math.floor(Math.random() * 9999);
	var newBlock = '<div class="row position-relative pt-3"><div class="removeItem" style="top:25px" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div><div class="col-md-3"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required></div><div class="col-md-3"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required></div><div class="col-md-3"><input type="number" name="disCount[]" class="form-control" placeholder="Discount%"></div><div class="col-md-3"><input type="hidden" name="prodImg[]" id="img'+thumID+'" class="form-control fileselector" placeholder="upload image (250x250px)"><div class="imgthumbnail" id="'+thumID+'" onClick="addImages(this.id,180,180);"></div></div></div>';
	$('#'+blid).append(newBlock);
	
}

function addThreRows(blid){
		
	var thumID = blid + Math.floor(Math.random() * 9999);
	var newBlock = '<div class="row position-relative pt-2"><div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div><div class="col-md-4"><input type="text" name="prodName[]" class="form-control" placeholder="Product name" required></div><div class="col-md-4"><input type="text" name="prodUrl[]" class="form-control" placeholder="Url" required></div><div class="col-md-4"><input type="hidden" name="prodImg[]" id="img'+thumID+'" class="form-control fileselector" placeholder="upload image (250x250px)"><div class="imgthumbnail" id="'+thumID+'" onClick="addImages(this.id,250,250);"></div></div></div>';
	$('#'+blid).append(newBlock);	
};

function addThreRowss(blid){	
	var thumID = blid + Math.floor(Math.random() * 9999);
	var newBlock = '<div class="row position-relative pt-2"><div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div><div class="col-md-4"><input type="text" name="prodNames[]" class="form-control" required></div><div class="col-md-4"><input type="text" name="prodUrls[]" class="form-control" required></div><div class="col-md-4"><input type="hidden" name="prodImgs[]" id="img'+thumID+'" class="form-control fileselector" placeholder="upload image (250x250px)"><div class="imgthumbnail" id="'+thumID+'" onClick="addImages(this.id,250,250);"></div></div></div>';
	$('#'+blid).append(newBlock);	
};

function addAuthRows(auid){	
	var newBlock = '<div class="row position-relative pt-2"><div class="removeItem" onclick="removeItem(this)" style="top:15px"><i class="fas fa-times-circle text-danger"></i></div><div class="col-md-6"><input type="text" name="authors[]" class="form-control" placeholder="Author name" required="required" value=""></div><div class="col-md-6"><input type="text" name="authUrl[]" class="form-control" placeholder="Url" required="required" value=""></div></div>';
	$('#'+auid).append(newBlock);	
};

function removeItem(elem){	
	$(elem).parent('div').remove();
	console.log('row removed');	
};

function addImages(ids,sizesh,sizesv){
   $('#uploaderid').val('img'+ids);
   $('#sizesh').val(sizesh);$('#sizesv').val(sizesv);   
   $('#prodUploader').click();	
};


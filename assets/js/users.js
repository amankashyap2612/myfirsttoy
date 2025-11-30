// JavaScript Document
$(document).ready(function(){
  $("#frmLogin").submit(function(e){
  e.preventDefault();
  var form = $(this);
  $('#btnlogin').prop('disabled',true);
  $('#btnlogin').addClass('disabled');
  $('#btnlogin').val('Wait ...');
	$.ajax({
	url: baseURL+'/login/validatelogin',
	type: "POST",
	dataType: 'json',
	data: form.serialize(),
	success: function(data){
		$('#btnlogin').prop('disabled',false);
		$('#btnlogin').removeClass('disabled');
		$('#btnlogin').val('CONTINUE');
		if(data.status == 1){
			$('.landinglogin').hide();
			$('.loginwithotp').show();
			$('.txt_csrfname').val(data.token);
			$('#otp1').focus();			
		}else{
			$('.message').html(data.message);
			$('.txt_csrfname').val(data.token);
		};
		console.log(data);
	},
	error: function() {
		$('#btnlogin').prop('disabled',false);
		alert('something went wrong, try again!');
	}	  
	});  
  });
  
  // otp login
  $("#loginwithotp").submit(function(e){
  e.preventDefault();
  var form = $(this);
  $('#btn_otplogin').prop('disabled',true);
	$.ajax({
	url: baseURL+'/login/loginwithotp',
	type: "POST",
	dataType: 'json',
	data: form.serialize(),
	success: function(data){
		$('#btn_otplogin').prop('disabled',false);
		if(data.status == 1){
			window.location.href = baseURL+"/useraccount/profile";
			$('.txt_csrfname').val(data.token);
		}else{
			$('.message').html(data.message);
			$('.txt_csrfname').val(data.token);
		};
	},
	error: function() {
		$('#btn_otplogin').prop('disabled',false);
		alert('something went wrong, try again!');
	}	  
	});  
  });
  
  
  // password login
  $("#loginwithpass").submit(function(e){
  e.preventDefault();
  var form = $(this);
  $('#btn_logwithpass').prop('disabled',true);
	$.ajax({
	url: baseURL+'/login/loginwithpassword',
	type: "POST",
	dataType: 'json',
	data: form.serialize(),
	success: function(data){
		$('#btn_logwithpass').prop('disabled',false);
		if(data.status == 1){
			window.location.href = baseURL+"/useraccount/profile";
		}else{
			$('.message').html(data.message);
			$('.txt_csrfname').val(data.token);
		};
		console.log(data);
	},
	error: function() {
		$('#btn_logwithpass').prop('disabled',false);
		alert('something went wrong, try again!');
	}	  
	});  
  });


  $("#notps").submit(function(e){
    e.preventDefault();
    var form = $(this);	  
    $('#resendOTP a').prop('disabled',true);
    $('.resendOTP').html('<small class="text-primary">Re sending OTP ...</small>');
	$.ajax({
	url: baseURL+'/login/resend-otp',
	type: "POST",
	dataType: 'json',
	data: form.serialize(),
	success: function(data){
		$('.txt_csrfname').val(data.token);
		$('#btn_otplogin').prop('disabled',false);
		if(data.status == 1){
			$('.resendOTP').html('<small class="text-success">OTP re sent successfully!</small>');
		}else{
			$('.resendOTP').html('<small class="text-danger">Failed re sending!</small>');
		}
		console.log(data);
	},
	error: function() {
		$('.resendOTP').html('<small class="text-danger">Failed re sending!</small>');
	}	  
	});	
	}); 

  // retrieve password
  $("#retrievepass").submit(function(e){
  e.preventDefault();
  var form = $(this);
  $('#btn_retrievepass').prop('disabled',true);
  $('#btn_retrievepass').addClass('disabled');
  $('#btn_retrievepass').val('Wait ...');  
	$.ajax({
	url: baseURL+'/login/retrievepassword',
	type: "POST",
	dataType: 'json',
	data: form.serialize(),
	success: function(data){
		$('#btn_retrievepass').prop('disabled',false);
		$('#btn_retrievepass').removeClass('disabled');
		$('#btn_retrievepass').val('Submit');		
		if(data.status == 1){
			
			$('.messagep').html(data.message);
			setInterval(function() {
			window.location.href = baseURL+"/useraccount/login";
			}, 2000);
			
		}else{
			$('.messagep').html(data.message);
			$('.txt_csrfname').val(data.token);
		};
		console.log(data);
	},
	error: function() {
		$('#btn_retrievepass').prop('disabled',false);
		$('#btn_retrievepass').removeClass('disabled');
		$('#btn_retrievepass').val('Submit');
		alert('something went wrong, try again!');
	}	  
	});  
  });


/* otp paste */

var $inputs = $(".tabable");
var intRegex = /^\d+$/;
// Prevents user from manually entering non-digits.
$inputs.on("input.fromManual", function(){
    if(!intRegex.test($(this).val())){
        $(this).val("");
    }
});

// Prevents pasting non-digits and if value is 6 characters long will parse each character into an individual box.
$inputs.on("paste", function() {
    var $this = $(this);
    var originalValue = $this.val();
	console.log($this);
    $this.val("");
    $this.one("input.fromPaste", function(){
        $currentInputBox = $(this);
        var pastedValue = $currentInputBox.val();
        if (pastedValue.length == 6 && intRegex.test(pastedValue)) {
            pasteValues(pastedValue);
        }
        else {
            $this.val(originalValue);
        }
        $inputs.attr("maxlength", 1);
    });
    $inputs.attr("maxlength", 6);
});

    
});

function pasteValues(element) {
    var values = element.split("");

    $(values).each(function(index) {
        var $inputBox = $('.tabable[name="otp[' + (index + 1) + ']"]');
        $inputBox.val(values[index])
    });
}

function dowithpass(){ 			
	
	$('.loginwithotp').hide(); 
	$('.loginwithpassword').show();
	//$("#loginwithpassword").load(location.href + " #loginwithpassword"); 
	
}

function resendOTP(otptype){	
	$('#notps').submit();
}

function getnewpass(){
	
	$('.loginwithpassword').hide();
	$('.retrievepassword').show();
	
}

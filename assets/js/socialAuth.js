// JavaScript Document
// Login with Google
function handleCredentialResponse(response) {
  let result = parseJwt(response.credential);
  console.log(result);
  let data = {
	  id          : result.sub,
	  first_name  : result.given_name,
	  last_name   : result.family_name,
	  email       : result.email,
	  image_url   : result.picture,
  };
  $('.globalLoader').show();  
  // CSRF Hash
  var csrfName = $('.txt_csrfname').attr('name');
  var csrfHash = $('.txt_csrfname').val();	     
  $.ajax({  
	  url: baseURL+'/useraccount/login/sociallogin',
	  type: 'post',
	  data: {socialid:result.sub,[csrfName]: csrfHash,fname:result.given_name,lname:result.family_name,email:result.email,social_logintype:'google'},
	  success:function(data){
           console.log(data);
		   $('.globalLoader').hide();
		   window.location.href=data;
        }  
  });  
}

function parseJwt(token) {
  var base64Url = token.split('.')[1];
  var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
  var jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
	  return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
  }).join(''));

  return JSON.parse(jsonPayload);
};


// Login with Facebook
window.fbAsyncInit = function() {
  FB.init({
	appId      : '684676876611852',
	cookie     : true,
	xfbml      : true,
	version    : 'v3.2'
  });  
  // Check whether the user already logged in
  FB.getLoginStatus(function(response) {
	  if (response.status === 'connected') {
		  //display user data
		  // getFbUserData();
	  }
  });
};

// Facebook login with JavaScript SDK
function fbLogin() {
  FB.login(function (response) {
	  if (response.authResponse) {
		  getFbUserData();
	  } else {
		  //alert("User cancelled login or did not fully authorize.");
	  }
  }, {scope: 'email'});
}

function getFbUserData(){
  FB.api('/me', {locale: 'en_US', fields: 'id,first_name,last_name,email,link,gender,locale,picture'},
  function (response) {
	  //console.log(response);
	  let data = {
		  id          : response.id,
		  first_name  : response.first_name,
		  last_name   : response.last_name,
		  email       : response.email,
		  image_url   : response.picture.data.url,
	  };
  
	  $('.globalLoader').show();  
	  // CSRF Hash
	  var csrfName = $('.txt_csrfname').attr('name');
	  var csrfHash = $('.txt_csrfname').val();	     
	  $.ajax({  
		 url: baseURL+'/useraccount/login/sociallogin',
		 type: 'post',
		 data: {socialid:response.id,[csrfName]:csrfHash,fname:response.first_name,lname:response.last_name,email:response.email,social_logintype:'facebook'},
		 success:function(data){
			   console.log(data);
			   $('.globalLoader').hide();
			   window.location.href=data;
			}  
	  });	  
	  
	  
  });
}
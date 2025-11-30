// JavaScript Document


function updateNotifications() {

 
    $.ajax({
        url: 'https://www.myfirstoys.com/user-notifications',
        type: 'GET',
        success: function (data) {
             var notifications = Array.isArray(data.notifications) ? data.notifications : [];

            updateDropdown(notifications);
        },
        error: function () {
            alert('Something went wrong, try again!');
        }
    });
}

function timeAgo(timestamp) {
    const now = new Date();
    const createdAt = new Date(timestamp);
    const seconds = Math.floor((now - createdAt) / 1000);

    let interval = Math.floor(seconds / 31536000);
    if (interval > 1) {
        return interval + " years ago";
    }
    interval = Math.floor(seconds / 2592000);
    if (interval > 1) {
        return interval + " months ago";
    }
    interval = Math.floor(seconds / 86400);
    if (interval > 1) {
        return interval + " days ago";
    }
    interval = Math.floor(seconds / 3600);
    if (interval > 1) {
        return interval + " hours ago";
    }
    interval = Math.floor(seconds / 60);
    if (interval > 1) {
        return interval + " minutes ago";
    }
    return Math.floor(seconds) + " seconds ago";
}
function truncateMessage(message, maxLength) {
    if (message.length <= maxLength) {
        return message;
    } else {
        const truncatedMessage = message.slice(0, maxLength);
        return truncatedMessage + '...';
    }
}
function updateDropdown(notifications) {
    // console.log(notifications);
    $('#user_notification').empty();

    const unreadNotifications = notifications.filter(notification => notification.read_at === null);
    $('.noti-count').text(unreadNotifications.length);
    notifications.forEach(function (notification) {
        
        var envelopeIcon = (notification.read_at !== null) ? 'fas fa-envelope-open' : 'fas fa-envelope';
        
        var html = '<li><a href="'+notification.url+'" target="_blank"class="notification-link" data-notification-id="' + notification.id + '">' +
            '<i class="' + envelopeIcon + ' mr-2 menu-icon"></i>' +
            truncateMessage(notification.message, 27)+
            '<span class="float-right  notificationTimestamp" style="font-size:10px;">' + timeAgo(notification.created_at) + '</span>' +
            '</a></li><hr class="p-1 m-0">';

            $('#user_notification').append(html);
    });
    
     $('.notification-link').click(function(e) {
     e.preventDefault();
     var notificationId = $(this).data('notification-id');
     markNotificationAsRead(notificationId);
     window.open($(this).attr('href'), '_blank');
  });
}
function markNotificationAsRead(notificationId) {
    $.ajax({
        url: '/mark-notification-read/' + notificationId,
        method: 'get',
        success: function(response) {
            console.log('Notification marked as read successfully');
        },
        error: function(error) {
            console.error('Error marking notification as read:', error);
        }
    });
}
updateNotifications();
setInterval(updateNotifications, 10000);




  $(window).scroll(function(){
      //alert("hiiii");
  var scroll = $(window).scrollTop();
  if (scroll >= 100) {$('#go-to-top').fadeIn()} else{ $('#go-to-top').fadeOut();}
  })  
  $('#go-to-top').each(function(){
  $(this).click(function(){ 
	  $('html,body').animate({ scrollTop: 0 }, 1500);
	  return false; 
  });
  });


$(document).ready(function() {
$('#actionMessage').click(function(e) {
    $(this).hide();
});
// select/change country/currency
$('#options select').change(function(e) {
    var countrycode = $(this).val();
	$('.frontloader').show();
	$.ajax({
	url: baseURL+'/usercountry?countrycode='+countrycode,
	type: "GET",
	success: function(data){ window.location.href = baseURL;},
	error: function() {
		$('.frontloader').hide();
		alert('something went wrong, try again!');
	}	  
	});	
});
  

  
  /* responsive menu */
  $(document).on('click','.js-menu_toggle.closed',function(e){
	  e.preventDefault(); $('.list_load, .list_item').stop();
	  $(this).removeClass('closed').addClass('opened');
	  $('.side_menu').css({ 'left':'0px' });
	  $('.burger_box').css({ 'margin-right': '-25px' });
	  var count = $('.list_item').length;
	  $('.list_load').slideDown( (count*.6)*100 );
	  $('.list_item').each(function(i){
		  var thisLI = $(this);
		  timeOut = 100*i;
		  setTimeout(function(){
			  thisLI.css({
				  'opacity':'1',
				  'margin-left':'0'
			  });
		  },100*i);
	  });
  });
  $(document).on('click','.js-menu_toggle.opened',function(e){
	  e.preventDefault(); $('.list_load, .list_item').stop();
	  $(this).removeClass('opened').addClass('closed');
	  $('.side_menu').css({ 'left':'-280px' });
	  var count = $('.list_item').length;
	  $('.list_item').css({
		  'opacity':'0',
		  'margin-left':'-20px'
	  });
	  $('.burger_box').css({ 'margin-right': '-25px' });
	  $('.list_load').slideUp(300);
  }); 
  /* responsive menu end */
  
  $(".tbCatlinks").hover(function(){
	  $('.cattabs').removeClass('pcat_active');
	  $(this).addClass("pcat_active");
  });   
    
});

// toggle all category lists.
function openCats(evt, cityName) {
  // Declare all variables
  var i, tabcontent, tablinks;
  // Get all elements with class="tabcontent" and hide them
  tabcontent = document.getElementsByClassName("tbCatcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  // Get all elements with class="tablinks" and remove the class "active"
  tablinks = document.getElementsByClassName("tbCatlinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  // Show the current tab, and add an "active" class to the link that opened the tab
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}

function toggle(str){
  $('#mv'+str).toggle('show', function(){
	  if( $('#mv'+str).is(':visible') ){
		  $('#'+str).text('less');
	  }else{
		  $('#'+str).text('more');
	  }
  });
}

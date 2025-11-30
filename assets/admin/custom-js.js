// JavaScript Document
 var baseUrl = document.querySelector('meta[name="base-url"]').getAttribute("content");
function togglepassword(inputid,iconid){
	
    var notVisible = $("#"+inputid).attr("type");
    if (notVisible === "password") {
      $("#"+iconid).attr("class", "far fa-eye toggle-password");
      $("#"+inputid).attr("type", "text");
    } else {
      $("#"+iconid).attr("class", "far fa-eye-slash toggle-password");
      $("#"+inputid).attr("type", "password");
    }
	
};

function validateotp(fid){
	var vals = $('#'+fid).val();
	if(isNaN(vals)){
	   alert('Invalid value entered!');
    }else{
	   var lc = fid.substr(fid.length - 1);
	   $('#otp'+(parseInt(lc)+1) ).focus();
    }	
};

function updateNotifications() {

 
    $.ajax({
        url: baseUrl +'/admin-notifications',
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
    console.log(notifications);
    $('#notificationDropdown .dropdown-item:not(.dropdown-footer)').remove();

    const unreadNotifications = notifications.filter(notification => notification.read_at === null);
    $('#notificationCount').text(unreadNotifications.length);
    notifications.forEach(function (notification) {
        
        var envelopeIcon = (notification.read_at !== null) ? 'fas fa-envelope-open' : 'fas fa-envelope';
        
        var html = '<a href="'+notification.url+'" class="dropdown-item notification-link" data-notification-id="' + notification.id + '">' +
            '<i class="' + envelopeIcon + ' mr-2"></i>' +
            '<span class="notificationMessage">' + truncateMessage(notification.message, 27) + '</span>' +
            '<span class="float-right  notificationTimestamp" style="font-size:10px;">' + timeAgo(notification.created_at) + '</span>' +
            '</a>'+
            '<div class="dropdown-divider"></div>';

        $('#notificationDropdown').append(html);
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
        url: '/admin-mark-notification-read/' + notificationId,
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
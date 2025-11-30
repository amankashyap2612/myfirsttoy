<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class UserNotificationModel extends Model{
	
    protected $table = 'mft_user_notifications';
	protected $primaryKey = 'id';    
    protected $allowedFields = 
       ['user_id','url', 'message','read_at', 'created_at'];
	

}

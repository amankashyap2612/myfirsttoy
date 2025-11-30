<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class AdminNotificationModel extends Model{
	
    protected $table = 'mft_admin_notifications';
	protected $primaryKey = 'id';    
    protected $allowedFields = 
       ['admin_id','url', 'message','read_at', 'created_at'];
	

}

<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class AdminModel extends Model{
	
    protected $table = 'mft_admin';
	protected $primaryKey = 'admin_id';    
    protected $allowedFields = [
        'admin_id',
		'user_name',
		'user_id',		
        'user_pass',
        'user_email',
        'user_contact',
		'user_profile_pic',
		'user_role',
		'date_created',
		'last_updated',
		'last_login',
		'active_status'
    ];
	

}

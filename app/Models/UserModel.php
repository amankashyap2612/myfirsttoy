<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class UserModel extends Model{
	
    protected $table = 'mft_users';
	protected $primaryKey = 'user_id';    
    protected $allowedFields = [
        'user_id',
		'user_type',
        'userid',
        'user_pass',
        'user_firstname',
		'user_lastname',
		'user_nickname',
		'user_profile_pic',
		'user_country_code',
		'user_contact',
		'user_alt_contact',
		'user_email',
		'date_created',
		'date_updated',
		'last_login',
		'active_status'
    ];
}

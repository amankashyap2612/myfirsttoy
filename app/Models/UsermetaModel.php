<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class UsermetaModel extends Model{
	
    protected $table = 'mft_users_meta';
    
    protected $allowedFields = [
        'user_id',
        'user_int_id',
        'address1',
        'city',
		'state',
		'country',
		'pincode',
		'langlat',
		'land_mark',
		'fb_id',
		'google_id'
    ];
}

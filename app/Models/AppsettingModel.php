<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class AppsettingModel extends Model{
	
    protected $table = 'mft_settings';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'app_url ',
		'app_address',
        'app_city',
        'app_state',
        'app_pincode',
		'app_email',
		'app_contact',
		'app_logo',
		'app_icon',
		'app_secondary_contact',
		'app_facebook',
		'app_youtube',
		'app_linkedIn',
		'app_twitter',
		'app_instagram',
		'app_whatsapp',
		'last_updated',
		'app_active_status'
    ];
}




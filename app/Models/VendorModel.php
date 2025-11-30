<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class VendorModel extends Model{
	
    protected $table = 'mft_vendor';
	protected $primaryKey = 'vendor_id';    
    protected $allowedFields = [
        'vendor_id',
		'vendor_name',
		'vendor_uid',		
        'vendor_pass',
        'vendor_email',
        'vendor_contact',
		'vendor_alt_contact',
		'user_profile_pic',
		'date_created',
		'last_updated',
		'last_login',
		'active_status'
    ];	
	
}

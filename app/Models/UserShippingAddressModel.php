<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class UserShippingAddressModel extends Model{
	
    protected $table = 'mtf_shipping_address';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'id',
        'user_id',
        'u_name',
        'house_no',
		'street_name',
		'landmark',
		'pincode',
		'city_name',
		'state_name',
		'country',
		'country_code',
		'mobile_number'
    ];
}

<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class AppcountriesModel extends Model{
	
    protected $table = 'app_countries';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'app_country',
		'app_country_code',
        'app_country_currency',
        'active_status'
    ];
}

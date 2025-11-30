<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class DiscountModel extends Model{
	
    protected $table = 'mft_discounts';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'id',
		'subject',
        'body',
        'created_at',
        'updated_at'
    ];
}

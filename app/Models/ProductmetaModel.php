<?php 
namespace App\Models;  
use CodeIgniter\Model;
  
class ProductmetaModel extends Model{
	
    protected $table = 'mft_product_meta';
	protected $primaryKey = 'id';    
    protected $allowedFields = [
        'attr',
		'vals'
    ];
}
